<?php

declare(strict_types=1);

namespace App\Core\Services;

final class BusinessToolService
{
    private const TOOLS = array(
        'http-errors' => array('script' => 'http_error_crawler.py', 'extension' => 'csv'),
        'xml-sitemap' => array('script' => 'sitemap_crawler.py', 'extension' => 'xml'),
    );

    public function fullLimit(): int
    {
        $value = filter_var($_ENV['BUSINESS_TOOLS_FULL_LIMIT'] ?? null, FILTER_VALIDATE_INT);
        if (!is_int($value) || $value < 1) {
            throw new \RuntimeException('BUSINESS_TOOLS_FULL_LIMIT must be a positive integer.');
        }
        return $value;
    }

    public function startJob(string $tool, string $url, bool $full = false): array
    {
        if (!isset(self::TOOLS[$tool])) {
            throw new \InvalidArgumentException('Unknown business tool.');
        }
        $url = $this->normalizeAndValidateUrl($url);
        if ($this->apiUrl() !== '') {
            $job = $this->apiJson('POST', '/jobs', array(
                'tool' => $tool,
                'url' => $url,
                'limit' => $this->fullLimit(),
                'workers' => $this->limitFromEnvironment('BUSINESS_TOOLS_HTTP_WORKERS', 8, 1, 20),
            ));
            $jobToken = (string) ($job['job_token'] ?? '');
            if (preg_match('/^[a-f0-9]{48}$/', $jobToken)) {
                $this->createLocalFallbackJob($jobToken, $tool, $url, $full);
            }
            return $job;
        }
        $this->purgeExpiredJobs();
        $jobToken = bin2hex(random_bytes(24));
        $directory = $this->jobsDirectory() . '/' . $jobToken;
        if (!mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new \RuntimeException('The crawl job could not be created.');
        }
        $this->writeJob($jobToken, array(
            'status' => 'running',
            'message' => 'Starting the crawler…',
            'tool' => $tool,
            'url' => $url,
            'full' => $full,
            'created_at' => time(),
            'state' => array(
                'queue' => array($url),
                'visited' => array(),
                'checked' => array(),
                'inspected' => array(),
                'rows' => array(),
                'limit' => $this->fullLimit(),
                'report_token' => bin2hex(random_bytes(24)),
            ),
        ));
        return array('job_token' => $jobToken, 'status' => 'queued');
    }

    public function advanceJob(string $jobToken): ?array
    {
        if ($this->apiUrl() !== '') {
            $apiJob = $this->job($jobToken);
            if ($apiJob !== null) {
                return $apiJob;
            }
        }
        $job = $this->localJob($jobToken);
        if ($job === null || ($job['status'] ?? '') !== 'running' || !is_array($job['state'] ?? null)) {
            return $job;
        }
        $state = $job['state'];
        $queue = array_values(array_filter((array) ($state['queue'] ?? array()), 'is_string'));
        $visited = array_fill_keys((array) ($state['visited'] ?? array()), true);
        $limit = (int) ($state['limit'] ?? $this->fullLimit());
        $currentUrl = null;
        while ($queue !== array() && $currentUrl === null) {
            $candidate = array_shift($queue);
            if (!isset($visited[$candidate])) {
                $currentUrl = $candidate;
            }
        }
        if ($currentUrl === null || count($visited) >= $limit) {
            return $this->completePortableJob($jobToken, $job, $state, $queue, $visited);
        }
        $visited[$currentUrl] = true;
        $job['message'] = sprintf('Crawling page %d of up to %d · Now crawling: %s', count($visited), $limit, $currentUrl);
        $job['progress'] = array(
            'pages_crawled' => count($visited),
            'max_pages' => $limit,
            'resources_checked' => count(array_unique((array) ($state['checked'] ?? array()))),
            'current_url' => $currentUrl,
        );
        $response = $this->portableRequest($currentUrl);
        if ($response['status'] >= 400 || $response['status'] === 0) {
            if ($job['tool'] === 'http-errors') {
                $state['rows'][] = array('url' => $currentUrl, 'status' => $response['status'], 'type' => 'PAGE', 'found_on' => $currentUrl);
            }
        } elseif (str_contains(strtolower($response['content_type']), 'text/html')) {
            $state['inspected'][] = $currentUrl;
            if ($job['tool'] === 'xml-sitemap') {
                $state['rows'][] = array('url' => $currentUrl, 'last_modified' => $response['last_modified']);
            }
            $links = $this->extractPortableLinks($currentUrl, $response['body']);
            foreach ($links['pages'] as $url) {
                if (!isset($visited[$url]) && !in_array($url, $queue, true)) {
                    $queue[] = $url;
                }
            }
            if ($job['tool'] === 'http-errors') {
                $checked = array_fill_keys((array) ($state['checked'] ?? array()), true);
                $pendingResources = array();
                foreach ($links['resources'] as $resource) {
                    if (isset($checked[$resource['url']])) {
                        continue;
                    }
                    $checked[$resource['url']] = true;
                    $pendingResources[] = $resource;
                }
                foreach ($this->portableCheckResources($pendingResources, $currentUrl) as $error) {
                    $state['rows'][] = $error;
                }
                $state['checked'] = array_keys($checked);
            }
        }
        $state['queue'] = $queue;
        $state['visited'] = array_keys($visited);
        $job['state'] = $state;
        if ($queue === array() || count($visited) >= $limit) {
            return $this->completePortableJob($jobToken, $job, $state, $queue, $visited);
        }
        $this->writeJob($jobToken, $job);
        return $job;
    }

    public function job(string $jobToken): ?array
    {
        if (!preg_match('/^[a-f0-9]{48}$/', $jobToken)) {
            return null;
        }
        if ($this->apiUrl() !== '') {
            try {
                return $this->apiJson('GET', '/jobs/' . $jobToken);
            } catch (\Throwable $exception) {
                error_log('Business tools API status failed: ' . $exception->getMessage());
                return null;
            }
        }
        $file = $this->jobsDirectory() . '/' . $jobToken . '/job.json';
        clearstatcache(true, $file);
        $job = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        $progressFile = $this->jobsDirectory() . '/' . $jobToken . '/progress.json';
        if (is_array($job) && ($job['status'] ?? '') === 'running' && is_file($progressFile)) {
            $progress = json_decode((string) file_get_contents($progressFile), true);
            if (is_array($progress)) {
                $job['progress'] = $progress;
                $job['message'] = $this->progressMessage($progress);
            }
        }
        return is_array($job) ? $job : null;
    }

    public function executeJob(string $jobToken): void
    {
        $job = $this->job($jobToken);
        if ($job === null || ($job['status'] ?? '') !== 'queued') {
            return;
        }
        $job['status'] = 'running';
        $job['message'] = 'Starting the crawler…';
        $this->writeJob($jobToken, $job);
        try {
            $progressFile = $this->jobsDirectory() . '/' . $jobToken . '/progress.json';
            $result = $this->run((string) $job['tool'], (string) $job['url'], (bool) $job['full'], function (array $progress) use ($jobToken, &$job): void {
                $job['message'] = $this->progressMessage($progress);
                $job['progress'] = $progress;
                $this->writeJob($jobToken, $job);
            }, $progressFile);
            $job['status'] = 'complete';
            $job['message'] = ($job['full'] ?? false) ? 'Your full report is ready.' : 'Your preview is ready.';
            $job['result'] = $result;
            $job['completed_at'] = time();
        } catch (\Throwable $exception) {
            error_log('Business tool job failed: ' . $exception->getMessage());
            file_put_contents(
                dirname(__DIR__, 3) . '/var/business-tool-worker.log',
                sprintf("[%s] %s: %s\n", date(DATE_ATOM), $jobToken, $exception->getMessage()),
                FILE_APPEND | LOCK_EX,
            );
            $job['status'] = 'failed';
            $job['message'] = 'The website could not be crawled. Check the URL and try again.';
        }
        $this->writeJob($jobToken, $job);
    }

    public function run(string $tool, string $url, bool $full = false, ?callable $onProgress = null, ?string $progressFile = null): array
    {
        if (!isset(self::TOOLS[$tool])) {
            throw new \InvalidArgumentException('Unknown business tool.');
        }

        $url = $this->normalizeAndValidateUrl($url);
        $this->purgeExpiredReports();
        $token = bin2hex(random_bytes(24));
        $directory = dirname(__DIR__, 3) . '/var/business-tools/' . $token;
        if (!mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new \RuntimeException('The report workspace could not be created.');
        }

        $definition = self::TOOLS[$tool];
        $output = $directory . '/report.' . $definition['extension'];
        $script = dirname(__DIR__, 3) . '/scripts/business-tools/' . $definition['script'];
        $python = trim((string) ($_ENV['BUSINESS_TOOLS_PYTHON'] ?? 'python'));
        $limit = $this->fullLimit();
        $command = sprintf(
            '%s %s %s --max-pages %d --output %s%s%s',
            escapeshellarg($python),
            escapeshellarg($script),
            escapeshellarg($url),
            $limit,
            escapeshellarg($output),
            $tool === 'http-errors'
                ? ' --workers ' . $this->limitFromEnvironment('BUSINESS_TOOLS_HTTP_WORKERS', 8, 1, 20)
                : '',
            $progressFile !== null ? ' --progress-file ' . escapeshellarg($progressFile) : '',
        );

        $descriptors = array(1 => array('pipe', 'w'), 2 => array('pipe', 'w'));
        $process = proc_open($command, $descriptors, $pipes, dirname(__DIR__, 3));
        if (!is_resource($process)) {
            throw new \RuntimeException('The crawler could not be started.');
        }
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);
        $stdout = '';
        $stderr = '';
        $result = null;
        while (true) {
            $stdout .= (string) stream_get_contents($pipes[1]);
            $stderr .= (string) stream_get_contents($pipes[2]);
            while (($lineEnd = strpos($stdout, "\n")) !== false) {
                $line = trim(substr($stdout, 0, $lineEnd));
                $stdout = substr($stdout, $lineEnd + 1);
                $event = json_decode($line, true);
                if (is_array($event) && ($event['type'] ?? '') === 'progress' && $onProgress !== null) {
                    $onProgress($event);
                } elseif (is_array($event) && ($event['type'] ?? '') === 'result') {
                    $result = $event;
                }
            }
            $status = proc_get_status($process);
            if (!$status['running']) {
                $exitCode = $status['exitcode'];
                break;
            }
            usleep(150000);
        }
        $stdout .= (string) stream_get_contents($pipes[1]);
        $stderr .= (string) stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);
        if ($exitCode !== 0 || !is_file($output)) {
            $this->removeDirectory($directory);
            error_log('Business tool crawler failed: ' . trim((string) $stderr));
            throw new \RuntimeException('The website could not be crawled. Check the URL and try again.');
        }

        if ($result === null && trim($stdout) !== '') {
            $result = json_decode(trim($stdout), true);
        }
        if (!is_array($result)) {
            $this->removeDirectory($directory);
            throw new \RuntimeException('The crawler returned an unreadable result.');
        }

        $result['token'] = $token;
        $result['tool'] = $tool;
        $result['url'] = $url;
        $result['limit'] = $limit;
        file_put_contents($directory . '/metadata.json', json_encode($result, JSON_THROW_ON_ERROR), LOCK_EX);
        return $result;
    }

    public function report(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{48}$/', $token)) {
            return null;
        }
        if ($this->apiUrl() !== '') {
            try {
                $contents = $this->apiRequest('GET', '/reports/' . $token);
                $isXml = str_starts_with(ltrim($contents), '<?xml');
                $directory = dirname(__DIR__, 3) . '/var/business-tools/' . $token;
                if (!is_dir($directory)) {
                    mkdir($directory, 0700, true);
                }
                $path = $directory . '/report.' . ($isXml ? 'xml' : 'csv');
                file_put_contents($path, $contents, LOCK_EX);
                return array('path' => $path, 'filename' => $isXml ? 'sitemap.xml' : 'http-errors-preview.csv');
            } catch (\Throwable $exception) {
                error_log('Business tools API download failed: ' . $exception->getMessage());
                return null;
            }
        }
        $directory = dirname(__DIR__, 3) . '/var/business-tools/' . $token;
        $metadataFile = $directory . '/metadata.json';
        if (!is_file($metadataFile)) {
            return null;
        }
        $metadata = json_decode((string) file_get_contents($metadataFile), true);
        if (!is_array($metadata) || !isset(self::TOOLS[$metadata['tool'] ?? ''])) {
            return null;
        }
        $definition = self::TOOLS[$metadata['tool']];
        return array(
            'path' => $directory . '/report.' . $definition['extension'],
            'filename' => $metadata['tool'] === 'xml-sitemap' ? 'sitemap.xml' : 'http-errors-report.csv',
        );
    }

    private function apiUrl(): string
    {
        return rtrim(trim((string) ($_ENV['BUSINESS_TOOLS_API_URL'] ?? '')), '/');
    }

    private function apiJson(string $method, string $path, ?array $payload = null): array
    {
        $data = json_decode($this->apiRequest($method, $path, $payload), true);
        if (!is_array($data)) {
            throw new \RuntimeException('The crawler API returned invalid JSON.');
        }
        if (isset($data['error'])) {
            throw new \RuntimeException((string) $data['error']);
        }
        return $data;
    }

    private function apiRequest(string $method, string $path, ?array $payload = null): string
    {
        $key = trim((string) ($_ENV['BUSINESS_TOOLS_API_KEY'] ?? ''));
        if ($this->apiUrl() === '' || $key === '') {
            throw new \RuntimeException('The crawler API is not configured.');
        }
        $handle = curl_init($this->apiUrl() . $path);
        $headers = array('Authorization: Bearer ' . $key, 'Accept: application/json');
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $method === 'GET' ? 30 : 15,
        );
        if ($payload !== null) {
            $options[CURLOPT_POSTFIELDS] = json_encode($payload, JSON_THROW_ON_ERROR);
            $headers[] = 'Content-Type: application/json';
        }
        $options[CURLOPT_HTTPHEADER] = $headers;
        curl_setopt_array($handle, $options);
        $response = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $error = curl_error($handle);
        curl_close($handle);
        if (!is_string($response) || $status < 200 || $status >= 300) {
            throw new \RuntimeException($error !== '' ? $error : 'Crawler API request failed with HTTP ' . $status . '.');
        }
        return $response;
    }

    private function normalizeAndValidateUrl(string $url): string
    {
        $url = trim($url);
        if (!preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) {
            $url = str_starts_with($url, '//') ? 'https:' . $url : 'https://' . $url;
        }
        $parts = parse_url($url);
        if (filter_var($url, FILTER_VALIDATE_URL) === false
            || !is_array($parts) || !in_array(strtolower($parts['scheme'] ?? ''), array('http', 'https'), true)
            || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            throw new \InvalidArgumentException('Enter a valid public website URL.');
        }
        $addresses = gethostbynamel($parts['host']);
        if (!$addresses || array_filter($addresses, static fn(string $address): bool =>
            filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE) === false
        ) !== array()) {
            throw new \InvalidArgumentException('Enter a website URL that resolves to a public IP address.');
        }
        return $url;
    }

    private function limitFromEnvironment(string $key, int $default, int $minimum, int $maximum): int
    {
        $value = filter_var($_ENV[$key] ?? $default, FILTER_VALIDATE_INT);
        return is_int($value) ? max($minimum, min($maximum, $value)) : $default;
    }

    private function removeDirectory(string $directory): void
    {
        foreach (glob($directory . '/*') ?: array() as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        @rmdir($directory);
    }

    private function purgeExpiredReports(): void
    {
        $root = dirname(__DIR__, 3) . '/var/business-tools';
        foreach (glob($root . '/*', GLOB_ONLYDIR) ?: array() as $directory) {
            $modified = filemtime($directory);
            if ($modified !== false && $modified < time() - 86400) {
                $this->removeDirectory($directory);
            }
        }
    }

    private function jobsDirectory(): string
    {
        return dirname(__DIR__, 3) . '/var/business-tool-jobs';
    }

    private function createLocalFallbackJob(string $jobToken, string $tool, string $url, bool $full): void
    {
        $this->purgeExpiredJobs();
        $directory = $this->jobsDirectory() . '/' . $jobToken;
        if (!mkdir($directory, 0700, true) && !is_dir($directory)) {
            return;
        }
        $this->writeJob($jobToken, array(
            'status' => 'running',
            'message' => 'Starting the crawler…',
            'tool' => $tool,
            'url' => $url,
            'full' => $full,
            'created_at' => time(),
            'state' => array(
                'queue' => array($url),
                'visited' => array(),
                'checked' => array(),
                'inspected' => array(),
                'rows' => array(),
                'limit' => $this->fullLimit(),
                'report_token' => bin2hex(random_bytes(24)),
            ),
        ));
    }

    private function localJob(string $jobToken): ?array
    {
        if (!preg_match('/^[a-f0-9]{48}$/', $jobToken)) {
            return null;
        }
        $file = $this->jobsDirectory() . '/' . $jobToken . '/job.json';
        clearstatcache(true, $file);
        $job = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        return is_array($job) ? $job : null;
    }

    private function completePortableJob(string $jobToken, array $job, array $state, array $queue, array $visited): array
    {
        $token = (string) $state['report_token'];
        $directory = dirname(__DIR__, 3) . '/var/business-tools/' . $token;
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new \RuntimeException('The report workspace could not be created.');
        }
        $rows = array_values((array) ($state['rows'] ?? array()));
        if ($job['tool'] === 'http-errors') {
            $output = $directory . '/report.csv';
            $handle = fopen($output, 'wb');
            if ($handle === false) {
                throw new \RuntimeException('The preview report could not be written.');
            }
            fputcsv($handle, array('url', 'status', 'type', 'found_on'), ',', '"', '');
            foreach ($rows as $row) {
                fputcsv($handle, array($row['url'], $row['status'], $row['type'], $row['found_on']), ',', '"', '');
            }
            fclose($handle);
        } else {
            $output = $directory . '/report.xml';
            $xml = new \XMLWriter();
            $xml->openURI($output);
            $xml->startDocument('1.0', 'UTF-8');
            $xml->startElement('urlset');
            $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            foreach ($rows as $row) {
                $xml->startElement('url');
                $xml->writeElement('loc', (string) $row['url']);
                if (($row['last_modified'] ?? '') !== '') {
                    $xml->writeElement('lastmod', (string) $row['last_modified']);
                }
                $xml->endElement();
            }
            $xml->endElement();
            $xml->endDocument();
            $xml->flush();
        }
        $resourcesChecked = $job['tool'] === 'http-errors'
            ? count(array_unique((array) ($state['checked'] ?? array())))
            : 0;
        $resourceErrors = count(array_filter(
            $rows,
            static fn(array $row): bool => !in_array(strtoupper((string) ($row['type'] ?? '')), array('PAGE', 'HREF'), true),
        ));
        $workingResources = max(0, $resourcesChecked - $resourceErrors);
        $result = array(
            'pages_crawled' => count($visited),
            'pages_attempted' => count($visited),
            'pages_inspected' => count(array_unique((array) ($state['inspected'] ?? array()))),
            'pages_in_sitemap' => $job['tool'] === 'xml-sitemap' ? count($rows) : null,
            'resources_checked' => $resourcesChecked,
            'working_resources' => $workingResources,
            'success_rate' => $resourcesChecked > 0
                ? round(($workingResources / $resourcesChecked) * 100, 1)
                : 100.0,
            'errors_found' => $job['tool'] === 'http-errors' ? count($rows) : 0,
            'confirmed_issues' => $job['tool'] === 'http-errors' ? count(array_filter($rows, static fn(array $row): bool => (int) ($row['status'] ?? 0) >= 400 && !in_array((int) $row['status'], array(401, 403, 429), true))) : 0,
            'unverified_requests' => $job['tool'] === 'http-errors' ? count(array_filter($rows, static fn(array $row): bool => (int) ($row['status'] ?? 0) === 0 || in_array((int) $row['status'], array(401, 403, 429), true))) : 0,
            'has_more' => $queue !== array(),
            'rows' => $rows,
            'token' => $token,
            'tool' => $job['tool'],
            'url' => $job['url'],
            'limit' => (int) $state['limit'],
        );
        file_put_contents($directory . '/metadata.json', json_encode($result, JSON_THROW_ON_ERROR), LOCK_EX);
        unset($job['state']);
        $job['status'] = 'complete';
        $job['message'] = 'Your preview is ready.';
        $job['result'] = $result;
        $job['completed_at'] = time();
        $this->writeJob($jobToken, $job);
        return $job;
    }

    private function portableRequest(string $url, bool $body = true): array
    {
        if (!function_exists('curl_init')) {
            return array('status' => 0, 'body' => '', 'content_type' => '', 'last_modified' => '');
        }
        $host = parse_url($url, PHP_URL_HOST);
        $addresses = is_string($host) ? gethostbynamel($host) : false;
        if ($addresses === false || $addresses === array()) {
            return array('status' => 0, 'body' => '', 'content_type' => '', 'last_modified' => '');
        }
        foreach ($addresses as $address) {
            if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return array('status' => 0, 'body' => '', 'content_type' => '', 'last_modified' => '');
            }
        }
        $handle = curl_init($url);
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_NOBODY => !$body,
            CURLOPT_USERAGENT => 'SkaleupBusinessTools/1.0 (+https://skaleup.it.com/)',
            CURLOPT_MAXFILESIZE => 5000000,
        );
        $caBundle = trim((string) ($_ENV['BUSINESS_TOOLS_CA_BUNDLE'] ?? ''));
        if ($caBundle !== '' && is_file($caBundle)) {
            $options[CURLOPT_CAINFO] = $caBundle;
        }
        curl_setopt_array($handle, $options);
        $responseBody = curl_exec($handle);
        $curlError = curl_error($handle);
        $result = array(
            'status' => is_string($responseBody) ? (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE) : 0,
            'body' => is_string($responseBody) && $body ? $responseBody : '',
            'content_type' => (string) curl_getinfo($handle, CURLINFO_CONTENT_TYPE),
            'last_modified' => '',
        );
        if ($result['status'] === 0 && $curlError !== '') {
            error_log('Business tools HTTP request failed for ' . $url . ': ' . $curlError);
        }
        curl_close($handle);
        return $result;
    }

    private function portableCheckResources(array $resources, string $foundOn): array
    {
        if (!function_exists('curl_multi_init') || $resources === array()) {
            return array();
        }
        $errors = array();
        foreach (array_chunk($resources, 15) as $batch) {
            $multi = curl_multi_init();
            $handles = array();
            foreach ($batch as $resource) {
                $host = parse_url((string) $resource['url'], PHP_URL_HOST);
                $addresses = is_string($host) ? gethostbynamel($host) : false;
                if ($addresses === false || array_filter($addresses, static fn(string $address): bool => filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) !== array()) {
                    $errors[] = array('url' => $resource['url'], 'status' => 0, 'type' => $resource['type'], 'found_on' => $foundOn);
                    continue;
                }
                $handle = curl_init((string) $resource['url']);
                $options = array(
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => false,
                    CURLOPT_CONNECTTIMEOUT => 3,
                    CURLOPT_TIMEOUT => 6,
                    CURLOPT_NOBODY => true,
                    CURLOPT_USERAGENT => 'SkaleupBusinessTools/1.0 (+https://skaleup.it.com/)',
                );
                $caBundle = trim((string) ($_ENV['BUSINESS_TOOLS_CA_BUNDLE'] ?? ''));
                if ($caBundle !== '' && is_file($caBundle)) {
                    $options[CURLOPT_CAINFO] = $caBundle;
                }
                curl_setopt_array($handle, $options);
                curl_multi_add_handle($multi, $handle);
                $handles[spl_object_id($handle)] = array('handle' => $handle, 'resource' => $resource);
            }
            do {
                $status = curl_multi_exec($multi, $active);
                if ($active > 0) {
                    curl_multi_select($multi, 0.5);
                }
            } while ($active > 0 && $status === CURLM_OK);
            foreach ($handles as $item) {
                $statusCode = (int) curl_getinfo($item['handle'], CURLINFO_RESPONSE_CODE);
                if ($statusCode >= 400 || $statusCode === 0) {
                    $errors[] = array('url' => $item['resource']['url'], 'status' => $statusCode, 'type' => $item['resource']['type'], 'found_on' => $foundOn);
                }
                curl_multi_remove_handle($multi, $item['handle']);
                curl_close($item['handle']);
            }
            curl_multi_close($multi);
        }
        return $errors;
    }

    private function extractPortableLinks(string $pageUrl, string $html): array
    {
        if (trim($html) === '') {
            return array('pages' => array(), 'resources' => array());
        }
        $document = new \DOMDocument();
        @$document->loadHTML($html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        $pageHost = preg_replace('/^www\./', '', strtolower((string) parse_url($pageUrl, PHP_URL_HOST)));
        $pages = array();
        $resources = array();
        foreach (array('a' => array('href', 'HREF'), 'img' => array('src', 'IMG'), 'script' => array('src', 'JS'), 'link' => array('href', 'CSS')) as $tag => [$attribute, $type]) {
            foreach ($document->getElementsByTagName($tag) as $element) {
                if ($tag === 'link' && !in_array('stylesheet', preg_split('/\s+/', strtolower(trim($element->getAttribute('rel')))) ?: array(), true)) {
                    continue;
                }
                $raw = trim($element->getAttribute($attribute));
                if ($raw === '' || preg_match('/^(#|mailto:|tel:|javascript:|data:)/i', $raw)) {
                    continue;
                }
                $url = $this->resolvePortableUrl($pageUrl, $raw);
                if ($url === null) {
                    continue;
                }
                $candidateHost = preg_replace('/^www\./', '', strtolower((string) parse_url($url, PHP_URL_HOST)));
                $sameHost = $candidateHost === $pageHost;
                if ($type === 'HREF') {
                    if ($sameHost) {
                        $pages[$url] = true;
                    }
                } else {
                    $resources[$url] = array('url' => $url, 'type' => $type);
                }
            }
        }
        return array('pages' => array_keys($pages), 'resources' => array_values($resources));
    }

    private function resolvePortableUrl(string $base, string $reference): ?string
    {
        if (preg_match('#^https?://#i', $reference)) {
            $url = $reference;
        } else {
            $parts = parse_url($base);
            if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
                return null;
            }
            $origin = $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
            if (str_starts_with($reference, '//')) {
                $url = $parts['scheme'] . ':' . $reference;
            } elseif (str_starts_with($reference, '/')) {
                $url = $origin . $reference;
            } else {
                $path = (string) ($parts['path'] ?? '/');
                $url = $origin . rtrim(str_replace('\\', '/', dirname($path)), '/') . '/' . $reference;
            }
        }
        $url = preg_replace('/#.*$/', '', $url);
        return is_string($url) && filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : null;
    }

    private function purgeExpiredJobs(): void
    {
        foreach (glob($this->jobsDirectory() . '/*', GLOB_ONLYDIR) ?: array() as $directory) {
            $modified = filemtime($directory . '/job.json');
            if ($modified !== false && $modified < time() - 86400) {
                $this->removeDirectory($directory);
            }
        }
    }

    private function writeJob(string $jobToken, array $job): void
    {
        $file = $this->jobsDirectory() . '/' . $jobToken . '/job.json';
        file_put_contents($file . '.tmp', json_encode($job, JSON_THROW_ON_ERROR), LOCK_EX);
        rename($file . '.tmp', $file);
    }

    private function launchWorker(string $jobToken): void
    {
        $worker = dirname(__DIR__, 3) . '/scripts/business-tools/run-job.php';
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($worker) . ' ' . escapeshellarg($jobToken);
        if (PHP_OS_FAMILY === 'Windows') {
            $powershell = (string) ($_SERVER['SystemRoot'] ?? getenv('SystemRoot') ?: 'C:\\Windows')
                . '\\System32\\WindowsPowerShell\\v1.0\\powershell.exe';
            $quote = static fn(string $value): string => "'" . str_replace("'", "''", $value) . "'";
            $startCommand = sprintf(
                'Start-Process -FilePath %s -ArgumentList @(%s,%s) -WindowStyle Hidden',
                $quote(PHP_BINARY),
                $quote($worker),
                $quote($jobToken),
            );
            $process = proc_open(
                array($powershell, '-NoProfile', '-NonInteractive', '-Command', $startCommand),
                array(1 => array('pipe', 'w'), 2 => array('pipe', 'w')),
                $pipes,
            );
            if (is_resource($process)) {
                fclose($pipes[1]);
                fclose($pipes[2]);
                proc_close($process);
            }
            return;
        }
        exec($command . ' > /dev/null 2>&1 &');
    }

    private function progressMessage(array $progress): string
    {
        $detail = isset($progress['errors_found'])
            ? ' · ' . (int) $progress['errors_found'] . ' errors found'
            : ' · ' . (int) ($progress['pages_found'] ?? 0) . ' pages added';
        if (isset($progress['resources_checked'])) {
            $detail .= ' · ' . (int) $progress['resources_checked'] . ' resources checked';
        }
        $currentUrl = trim((string) ($progress['current_url'] ?? ''));
        return sprintf(
            'Crawling page %d of up to %d%s%s',
            (int) ($progress['pages_crawled'] ?? 0),
            (int) ($progress['max_pages'] ?? 0),
            $detail,
            $currentUrl !== '' ? ' · Now crawling: ' . $currentUrl : '',
        );
    }
}
