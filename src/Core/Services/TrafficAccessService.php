<?php

declare(strict_types=1);

namespace App\Core\Services;

use App\Core\Contracts\UserLocationProviderInterface;
use App\Core\Http\Request;

final class TrafficAccessService
{
    private const VERIFIED_BOTS = array(
        array(
            'agents' => array(
                'googlebot',
                'googleother',
                'adsbot-google',
                'google-adwords-instant-mobile',
                'google-macaron-detection-automation',
                'google-agent',
            ),
            'domains' => array('googlebot.com', 'google.com', 'googleusercontent.com'),
        ),
        array(
            'agents' => array('applebot'),
            'domains' => array('applebot.apple.com'),
        ),
        array(
            'agents' => array('bingbot'),
            'domains' => array('search.msn.com'),
        ),
        array(
            'agents' => array('hubspot crawler'),
            'domains' => array('hubspot.com'),
        ),
        array(
            'agents' => array('meta-webindexer', 'meta-externalads', 'meta-externalagent'),
            'domains' => array('facebook.com'),
        ),
        array(
            'agents' => array('yelpbot'),
            'domains' => array('yelp.com'),
        ),
        array(
            'agents' => array('ahrefsbot'),
            'domains' => array('ahrefs.com'),
        ),
        array(
            'agents' => array('quillbot'),
            'domains' => array('quillbot.com'),
        ),
        array(
            'agents' => array('oai-adsbot'),
            'domains' => array('openai.com'),
        ),
    );

    public function __construct(
        private readonly UserLocationProviderInterface $locationProvider,
    ) {}

    /** @param array<string, mixed> $server */
    public function shouldBlock(array $server): bool
    {
        if (! $this->isEnabled() || $this->isLocalRequest($server) || $this->isVerifiedBot($server)) {
            return false;
        }

        $countryCode = $this->countryCode($server);

        // Fail open when geolocation is unavailable so an API outage cannot take down the site.
        return $countryCode !== null && $countryCode !== 'US';
    }

    private function isEnabled(): bool
    {
        return filter_var($_ENV['US_ONLY_TRAFFIC'] ?? true, FILTER_VALIDATE_BOOL);
    }

    /** @param array<string, mixed> $server */
    private function countryCode(array $server): ?string
    {
        $cloudflareCountry = strtoupper(trim((string) ($server['HTTP_CF_IPCOUNTRY'] ?? '')));
        if (preg_match('/^[A-Z]{2}$/', $cloudflareCountry) === 1 && ! in_array($cloudflareCountry, array('XX', 'T1'), true)) {
            return $cloudflareCountry;
        }

        $location = $this->locationProvider->getUserLocation();
        $code = strtoupper(trim((string) ($location['country_code'] ?? '')));
        if (preg_match('/^[A-Z]{2}$/', $code) === 1) {
            return $code;
        }

        $name = strtolower(trim((string) ($location['country_name'] ?? '')));
        return in_array($name, array('united states', 'united states of america', 'usa'), true) ? 'US' : null;
    }

    /** @param array<string, mixed> $server */
    private function isLocalRequest(array $server): bool
    {
        $ip = (new Request(server: $server))->clientIp();
        return $ip === '127.0.0.1' || $ip === '::1';
    }

    /** @param array<string, mixed> $server */
    private function isVerifiedBot(array $server): bool
    {
        $userAgent = strtolower((string) ($server['HTTP_USER_AGENT'] ?? ''));
        $domains = $this->domainsForUserAgent($userAgent);

        if ($domains === null) {
            return false;
        }

        $ip = (new Request(server: $server))->clientIp();
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        $host = strtolower(rtrim((string) gethostbyaddr($ip), '.'));
        if ($host === '' || $host === $ip || ! $this->hostMatches($host, $domains)) {
            return false;
        }

        return in_array($ip, $this->resolveHost($host), true);
    }

    /** @return list<string>|null */
    private function domainsForUserAgent(string $userAgent): ?array
    {
        foreach (self::VERIFIED_BOTS as $bot) {
            foreach ($bot['agents'] as $agent) {
                if (str_contains($userAgent, $agent)) {
                    return $bot['domains'];
                }
            }
        }

        return null;
    }

    /** @param list<string> $domains */
    private function hostMatches(string $host, array $domains): bool
    {
        foreach ($domains as $domain) {
            $domain = strtolower(trim($domain, '.'));
            if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                return true;
            }
        }

        return false;
    }

    /** @return list<string> */
    private function resolveHost(string $host): array
    {
        $addresses = gethostbynamel($host) ?: array();
        $records = dns_get_record($host, DNS_AAAA);
        if (is_array($records)) {
            foreach ($records as $record) {
                if (isset($record['ipv6'])) {
                    $addresses[] = $record['ipv6'];
                }
            }
        }

        return array_values(array_unique($addresses));
    }
}
