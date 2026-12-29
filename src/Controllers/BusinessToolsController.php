<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Contracts\ContactFormInterface;
use App\Core\Contracts\ViewInterface;
use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
use App\Core\Services\BusinessToolService;
use App\Core\Services\FormSubmissionService;
use App\Core\Services\RequestBlocklistService;
use App\Core\Services\TurnstileService;
use App\Models\BusinessToolUsageModel;

final class BusinessToolsController
{
    public function __construct(
        private readonly ViewInterface $view,
        private readonly BusinessToolService $tools,
        private readonly ContactFormInterface $contactModel,
        private readonly RequestBlocklistService $requestBlocklistService,
        private readonly TurnstileService $turnstileService,
        private readonly BusinessToolUsageModel $usage,
    ) {}

    public function index(): void
    {
        $this->renderPage('inc/business-tools/landing');
    }

    public function httpErrors(): void
    {
        $this->renderPage('inc/business-tools/http-errors', 'http-errors');
    }

    public function sitemap(): void
    {
        $this->renderPage('inc/business-tools/sitemap', 'xml-sitemap');
    }

    public function automationRoiCalculator(): void
    {
        $this->renderPage('inc/business-tools/automation-roi-calculator', 'automation-roi-calculator');
    }

    public function run(): JsonResponse
    {
        $lastRun = (int) ($_SESSION['business_tool_last_run'] ?? 0);
        if ($lastRun > time() - 20) {
            $retryAfter = max(1, ($lastRun + 20) - time());
            return new JsonResponse(array(
                'error' => 'Please wait a few seconds before starting another crawl.',
                'retry_after' => $retryAfter,
            ), 429);
        }
        $_SESSION['business_tool_last_run'] = time();
        $tool = (string) ($_POST['tool'] ?? '');
        $url = (string) ($_POST['url'] ?? '');
        try {
            $job = $this->tools->startJob($tool, $url);
            $this->recordUsage($tool, 'submitted', 'queued', $url, null);
            return JsonResponse::success($job, 202);
        } catch (\InvalidArgumentException $exception) {
            return JsonResponse::error($exception->getMessage());
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            $this->recordUsage($tool, 'failed', 'submission_error', $url, null);
            return JsonResponse::error('We could not crawl that website. Please check the URL and try again.', 500);
        }
    }

    public function unlock(): JsonResponse
    {
        $token = (string) ($_POST['preview_token'] ?? '');
        $preview = $_SESSION['business_tool_previews'][$token] ?? null;
        if (!is_array($preview)) {
            return JsonResponse::error('Your preview has expired. Please run the tool again.');
        }
        $turnstileToken = (string) ($_POST['cf-turnstile-response'] ?? '');
        if (!$this->turnstileService->validate($turnstileToken, Request::fromGlobals()->clientIp())) {
            return JsonResponse::error('Verification failed. Please try again.', 403);
        }
        $toolName = $preview['tool'] === 'http-errors' ? 'HTTP Error Checker' : 'XML Sitemap Generator';
        $details = array(
            'Full report requested for manual generation and email delivery',
            'Tool: ' . $toolName,
            'Website: ' . $preview['url'],
            'Preview pages crawled: ' . (int) ($preview['pages_crawled'] ?? 0),
            'Preview page limit: ' . (int) ($preview['preview_limit'] ?? $this->tools->fullLimit()),
            'Requested report format: ' . ($preview['tool'] === 'http-errors' ? 'CSV' : 'XML'),
        );
        if ($preview['tool'] === 'http-errors') {
            $details[] = 'HTTP errors found in preview: ' . (int) ($preview['errors_found'] ?? 0);
            $details[] = 'Resources checked in preview: ' . (int) ($preview['resources_checked'] ?? 0);
        }
        if ((string) ($_POST['help_requested'] ?? '') === '1') {
            $details[] = 'Customer requested help resolving the reported issues: Yes';
        }
        $input = array(
            'form_type' => 'business-tool-' . $preview['tool'],
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'company' => trim((string) ($_POST['company'] ?? '')),
            'comment' => implode("\n", $details),
        );
        if ($this->requestBlocklistService->findMatchingSubmissionRule($input, $_SERVER) !== null
            || FormSubmissionService::containsMaliciousInput($input)) {
            return JsonResponse::error('Unable to process request.', 403);
        }
        $errors = $this->contactModel->validate($input);
        if ($errors !== array()) {
            return JsonResponse::error($errors);
        }
        if (!$this->contactModel->save($input)) {
            return JsonResponse::error('There was a problem submitting the form. Please try again.', 500);
        }

        $this->recordUsage(
            (string) $preview['tool'],
            'full_report_requested',
            'success',
            (string) $preview['url'],
            (int) ($preview['pages_crawled'] ?? 0),
            $token . ':full_report_requested',
        );

        unset($_SESSION['business_tool_previews'][$token]);
        return JsonResponse::success(array(
            'message' => 'Thanks. Your full report request has been received. We will generate it and email it to you.',
        ));
    }

    public function status(string $token): JsonResponse
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('X-Robots-Tag: noindex, nofollow');
        $job = $this->tools->advanceJob($token);
        if ($job === null) {
            return JsonResponse::error('Crawl job not found.', 404);
        }
        if (($job['status'] ?? '') === 'complete' && is_array($job['result'] ?? null)) {
            $reportToken = (string) ($job['result']['token'] ?? '');
            $_SESSION['business_tool_previews'][$reportToken] = array(
                'tool' => $job['result']['tool'],
                'url' => $job['result']['url'],
                'pages_crawled' => (int) ($job['result']['pages_crawled'] ?? 0),
                'errors_found' => (int) ($job['result']['errors_found'] ?? 0),
                'resources_checked' => (int) ($job['result']['resources_checked'] ?? 0),
                'preview_limit' => (int) ($job['result']['limit'] ?? $this->tools->fullLimit()),
            );
            $_SESSION['business_tool_downloads'][$reportToken] = true;
            $job['result']['preview_download'] = '/business-tools/download/' . $reportToken;
            $this->recordUsage(
                (string) ($job['result']['tool'] ?? ''),
                'completed',
                'success',
                (string) ($job['result']['url'] ?? ''),
                (int) ($job['result']['pages_crawled'] ?? 0),
                $token . ':completed',
            );
        } elseif (($job['status'] ?? '') === 'failed') {
            $this->recordUsage(
                (string) ($job['tool'] ?? ''),
                'failed',
                'crawl_error',
                (string) ($job['url'] ?? ''),
                null,
                $token . ':failed',
            );
        }
        return JsonResponse::success($job);
    }

    public function download(string $token): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        if (($_SESSION['business_tool_downloads'][$token] ?? false) !== true) {
            http_response_code(404);
            return;
        }
        $report = $this->tools->report($token);
        if ($report === null || !is_file($report['path'])) {
            http_response_code(404);
            return;
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $report['filename'] . '"');
        header('Content-Length: ' . filesize($report['path']));
        $preview = $this->findPreviewByReportToken($token);
        if ($preview !== null) {
            $this->recordUsage(
                (string) $preview['tool'],
                'downloaded',
                'success',
                (string) $preview['url'],
                (int) ($preview['pages_crawled'] ?? 0),
                $token . ':downloaded',
            );
        }
        readfile($report['path']);
    }

    private function recordUsage(
        string $tool,
        string $event,
        string $status,
        string $url,
        ?int $pageCount,
        ?string $dedupeKey = null,
    ): void {
        if (!in_array($tool, array('http-errors', 'xml-sitemap'), true)) {
            return;
        }
        $dedupeSessionKey = null;
        if ($dedupeKey !== null) {
            $dedupeSessionKey = 'business_tool_usage:' . hash('sha256', $dedupeKey);
            if (($_SESSION[$dedupeSessionKey] ?? false) === true) {
                return;
            }
        }

        $host = parse_url($url, PHP_URL_HOST);
        $targetHost = is_string($host) && $host !== ''
            ? strtolower(preg_replace('/^\*\./', '', $host) ?? $host)
            : null;
        $sessionHash = hash('sha256', (string) session_id());
        $recorded = $this->usage->record(
            $tool,
            $event,
            $status,
            $targetHost,
            $pageCount,
            (string) (Request::fromGlobals()->clientIp()),
            $sessionHash,
        );
        if ($recorded && $dedupeSessionKey !== null) {
            $_SESSION[$dedupeSessionKey] = true;
        }
    }

    private function findPreviewByReportToken(string $token): ?array
    {
        $preview = $_SESSION['business_tool_previews'][$token] ?? null;
        return is_array($preview) ? $preview : null;
    }

    private function renderPage(string $view, ?string $tool = null): void
    {
        $this->view->render($view, array(
            'tool' => $tool,
            'previewLimit' => $this->tools->fullLimit(),
        ));
    }
}
