<?php

declare(strict_types=1);

namespace Tests\Core\Services;

use App\Core\Contracts\UserLocationProviderInterface;
use App\Core\Services\TrafficAccessService;
use PHPUnit\Framework\TestCase;

final class TrafficAccessServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_ENV['US_ONLY_TRAFFIC']);
    }

    public function testAllowsUnitedStatesTraffic(): void
    {
        $service = $this->service(array('country_code' => 'US'));

        $this->assertFalse($service->shouldBlock($this->server()));
    }

    public function testBlocksKnownNonUnitedStatesTraffic(): void
    {
        $service = $this->service(array('country_code' => 'CA'));

        $this->assertTrue($service->shouldBlock($this->server()));
    }

    public function testBlocksUnverifiedBotNameFromNonUnitedStatesTraffic(): void
    {
        $service = $this->service(array('country_code' => 'DE'));

        $this->assertTrue($service->shouldBlock($this->server(array(
            'HTTP_USER_AGENT' => 'SEBot-WA',
        ))));
    }

    public function testBotLikeUserAgentDoesNotBypassCountryRestrictionWithoutDnsVerification(): void
    {
        $service = $this->service(array('country_code' => 'IL'));

        $this->assertTrue($service->shouldBlock($this->server(array(
            'REMOTE_ADDR' => 'not-an-ip',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 Google-Macaron-Detection-Automation',
        ))));
    }

    public function testCloudflareCountryHeaderTakesPrecedence(): void
    {
        $provider = $this->createMock(UserLocationProviderInterface::class);
        $provider->expects($this->never())->method('getUserLocation');
        $service = new TrafficAccessService($provider);

        $this->assertTrue($service->shouldBlock($this->server(array('HTTP_CF_IPCOUNTRY' => 'GB'))));
        $this->assertSame(
            array('country_code' => 'GB'),
            $service->getRestrictionDetails($this->server(array('HTTP_CF_IPCOUNTRY' => 'GB'))),
        );
    }

    public function testFailsOpenWhenCountryCannotBeDetermined(): void
    {
        $service = $this->service(array('country_name' => 'Localhost'));

        $this->assertFalse($service->shouldBlock($this->server()));
    }

    public function testCanBeDisabledByEnvironment(): void
    {
        $_ENV['US_ONLY_TRAFFIC'] = 'false';
        $provider = $this->createMock(UserLocationProviderInterface::class);
        $provider->expects($this->never())->method('getUserLocation');

        $this->assertFalse((new TrafficAccessService($provider))->shouldBlock($this->server()));
    }

    public function testRecognizesAgentNamesObservedInTrafficLogs(): void
    {
        $service = $this->service(array());
        $domainsForUserAgent = fn (string $userAgent): ?array => $this->domainsForUserAgent(strtolower($userAgent));

        $this->assertSame(array('applebot.apple.com'), $domainsForUserAgent->call($service, 'Mozilla/5.0 (Applebot/0.1)'));
        $this->assertSame(array('googlebot.com', 'google.com', 'googleusercontent.com'), $domainsForUserAgent->call($service, 'Mozilla/5.0 (compatible; GoogleOther)'));
        $this->assertSame(array('facebook.com'), $domainsForUserAgent->call($service, 'meta-externalads/1.1'));
        $this->assertSame(array('openai.com'), $domainsForUserAgent->call($service, 'Mozilla/5.0 (compatible; OAI-AdsBot/1.0)'));
        $this->assertSame(array('duckduckgo.com'), $domainsForUserAgent->call($service, 'DuckDuckBot/1.0'));
        $this->assertSame(array('perplexity.ai'), $domainsForUserAgent->call($service, 'PerplexityBot/1.0'));
        $this->assertSame(array('anthropic.com'), $domainsForUserAgent->call($service, 'ClaudeBot/1.0'));
        $this->assertNull($domainsForUserAgent->call($service, 'Mozilla/5.0 AppleWebKit/537.36'));
    }

    public function testHostnameMatchingRequiresADomainBoundary(): void
    {
        $service = $this->service(array());
        $hostMatches = fn (string $host, array $domains): bool => $this->hostMatches($host, $domains);

        $this->assertTrue($hostMatches->call($service, 'crawl-1.googlebot.com', array('googlebot.com')));
        $this->assertTrue($hostMatches->call($service, 'openai.com', array('openai.com')));
        $this->assertFalse($hostMatches->call($service, 'maliciousopenai.com', array('openai.com')));
        $this->assertFalse($hostMatches->call($service, 'googlebot.com.example.net', array('googlebot.com')));
    }

    /** @param array<string, string> $extra */
    private function server(array $extra = array()): array
    {
        return array_merge(array(
            'REMOTE_ADDR' => '203.0.113.10',
            'HTTP_USER_AGENT' => 'Mozilla/5.0',
        ), $extra);
    }

    /** @param array<string, string> $location */
    private function service(array $location): TrafficAccessService
    {
        $provider = $this->createStub(UserLocationProviderInterface::class);
        $provider->method('getUserLocation')->willReturn($location);
        return new TrafficAccessService($provider);
    }
}
