<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Http\JsonResponse;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Core\Http\Form\LeadFormRequest;
use App\Core\Services\RequestBlocklistService;
use App\Core\Services\TrafficAccessService;
use App\Core\Contracts\ViewInterface;
use Psr\Container\ContainerInterface;
use App\Middleware\AuthMiddleware;
use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\Exception\HttpRouteNotFoundException;
use App\Controllers\HomeController;
use App\Controllers\SolutionController;
use App\Controllers\BlogController;
use App\Controllers\ContactController;
use App\Controllers\LogController;
use App\Controllers\SubPageController;
use App\Controllers\MetaDataController;
use App\Controllers\EmailController;
use App\Controllers\PortfolioController;
use App\Controllers\LandingPageController;
use App\Controllers\BusinessToolsController;

class Routes
{
    private const REGION_RESTRICTION_PATH = '/not-available';

    private RouteCollector $router;
    private Dispatcher $dispatcher;
    private ContainerInterface $container;
    private PageContextProvider $pageContextProvider;

    public function __construct()
    {
        $this->container = Application::getInstance()->getContainer();
        $this->pageContextProvider = $this->container->get(PageContextProvider::class);
        $this->router = new RouteCollector();
        $this->registerRoutes();
        $resolver = new PhrouteHandlerResolver($this->container);
        $this->dispatcher = new Dispatcher($this->router->getData(), $resolver);
    }

    private function registerRoutes(): void
    {
        $this->router->filter('auth', function () {
            return $this->container->get(AuthMiddleware::class)->handle();
        });

        // Public routes
        $this->router->get('/', array(HomeController::class, 'index'));
        $this->router->get('/services', array(SolutionController::class, 'redirectLegacyServicesIndex'));
        $this->router->get('/services/{slug}', array(SolutionController::class, 'redirectLegacyServicesDetail'));
        $this->router->get('/' . $_ENV['URL_SERVICES_SOLUTIONS'], array(SolutionController::class, 'index'));
        $this->router->get('/' . $_ENV['URL_SERVICES_SOLUTIONS'] . '/{slug}', array(SolutionController::class, 'getSolutionDetail'));
        $this->router->get('/blog', array(BlogController::class, 'index'));
        $this->router->get('/blog/archive', array(BlogController::class, 'archive'));
        $this->router->get('/blog/{date}/{slug}', array(BlogController::class, 'getBlogDetail'));
        $this->router->get('/contact', array(ContactController::class, 'index'));
        $this->router->get('/our-work', array(PortfolioController::class, 'index'));
        $this->router->get('/our-work/{slug}', array(PortfolioController::class, 'getPortfolioDetail'));
        $this->router->get('/problems-we-solve', array(SubPageController::class, 'index'));
        $this->router->get(self::REGION_RESTRICTION_PATH, function (): void {
            http_response_code(451);
            $this->container->get(ViewInterface::class)->render('error/451');
        });

        $this->router->get('/thank-you', array(SubPageController::class, 'thankYou'));

        $this->router->get('/website-development', array(LandingPageController::class, 'websiteDevelopment'));
        $this->router->get('/website-rescue', array(LandingPageController::class, 'websiteRescue'));
        $this->router->get('/marketing', array(LandingPageController::class, 'marketing'));
        $this->router->get('/automation', array(LandingPageController::class, 'automation'));
        $this->router->get('/task-management', array(LandingPageController::class, 'taskManagement'));
        $this->router->post('/post-lead-form', function (): JsonResponse {
            return $this->container->get(LandingPageController::class)
                ->postLeadForm(new LeadFormRequest(Request::fromGlobals()));
        });

        $this->router->get('/email-template', array(EmailController::class, 'emailTemplate'));

        $this->router->get('/business-tools', array(BusinessToolsController::class, 'index'));
        $this->router->get('/business-tools/http-error-checker', array(BusinessToolsController::class, 'httpErrors'));
        $this->router->get('/business-tools/xml-sitemap-generator', array(BusinessToolsController::class, 'sitemap'));
        $this->router->get('/business-tools/automation-roi-calculator', array(BusinessToolsController::class, 'automationRoiCalculator'));

        $this->router->post('/business-tools/run', array(BusinessToolsController::class, 'run'));
        $this->router->post('/business-tools/unlock', array(BusinessToolsController::class, 'unlock'));
        $this->router->get('/business-tools/status/{token}', array(BusinessToolsController::class, 'status'));
        $this->router->get('/business-tools/download/{token}', array(BusinessToolsController::class, 'download'));

        $this->registerSegmentedGetRoutes('/meta-data', 3, array(MetaDataController::class, 'index'));

        $this->router->post('/', array(ContactController::class, 'submit'));
        $this->router->post('/contact-form', array(ContactController::class, 'submit'));
        $this->router->post('/log-button-click', array(LogController::class, 'logButtonClick'));
        $this->router->post('/email-list-signup', array(ContactController::class, 'submit'));
    }

    public function dispatch(): void
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
        $requestPath = rtrim($requestPath, '/') ?: '/';
        $requestBlocklistService = $this->container->get(RequestBlocklistService::class);
        $trafficAccessService = $this->container->get(TrafficAccessService::class);
        $restrictionDetails = $requestPath !== self::REGION_RESTRICTION_PATH
            ? $trafficAccessService->getRestrictionDetails($_SERVER)
            : null;

        $this->respond(function () use ($requestPath, $requestBlocklistService, $restrictionDetails): void {
            if ($restrictionDetails !== null) {
                $this->logRegionRestriction($restrictionDetails);

                if ($this->isPageRequestMethod() && ! $this->expectsJsonResponse()) {
                    header('Location: ' . self::REGION_RESTRICTION_PATH, true, 302);
                    return;
                }

                http_response_code(451);

                if ($this->expectsJsonResponse()) {
                    echo JsonResponse::error('Skale is not available in your region.');
                    return;
                }

                $this->container->get(ViewInterface::class)->render('error/451');
                return;
            }

            $matchedRule = $requestBlocklistService->findMatchingRequestRule($_SERVER, $requestPath);

            if ($matchedRule !== null) {
                http_response_code(403);

                if ($this->expectsJsonResponse()) {
                    echo JsonResponse::error($requestBlocklistService->getPublicMessage($matchedRule));
                    return;
                }

                $this->container->get(ViewInterface::class)->render('error/403', array(
                    'errorMessage' => $requestBlocklistService->getPublicMessage(
                        $matchedRule,
                        'This request has been blocked for security reasons.',
                    ),
                ));

                return;
            }

            try {
                $response = $this->dispatcher->dispatch(
                    $this->getDispatchMethod(),
                    $requestPath,
                );

                if ($response instanceof Response) {
                    $response->send();
                } elseif ($response !== null) {
                    echo $response;
                }
            } catch (HttpRouteNotFoundException $e) {
                $this->handleDynamicPageOrNotFound($requestPath);
            } catch (\Throwable $e) {
                $this->handleError($e);
            }
        });
    }

    private function handleDynamicPageOrNotFound(string $requestPath): void
    {
        if ($this->isPageRequestMethod() && $this->isDynamicPage($requestPath)) {
            $this->container->get(SubPageController::class)->index();
            return;
        }

        $this->handleNotFound();
    }

    private function isDynamicPage(string $requestPath): bool
    {
        $normalizedPath = trim($requestPath, '/');

        if ($normalizedPath === '') {
            return false;
        }

        return $this->pageContextProvider->resolve($normalizedPath) !== null;
    }

    /** @param array{country_code: string} $restrictionDetails */
    private function logRegionRestriction(array $restrictionDetails): void
    {
        $request = Request::fromGlobals();
        $server = $request->server();
        $requestUri = trim((string) ($_SERVER['REQUEST_URI'] ?? '/'));
        $entry = array(
            'timestamp' => gmdate('c'),
            'event' => 'region_restriction_redirect',
            'country_code' => $restrictionDetails['country_code'],
            'ip' => $request->clientIp(),
            'method' => strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')),
            'path' => parse_url($requestUri, PHP_URL_PATH) ?: '/',
            'query_string' => trim((string) ($_SERVER['QUERY_STRING'] ?? '')),
            'host' => trim((string) ($server['HTTP_HOST'] ?? '')),
            'referer' => trim((string) ($server['HTTP_REFERER'] ?? '')),
            'user_agent' => trim((string) ($server['HTTP_USER_AGENT'] ?? '')),
            'accept' => trim((string) ($server['HTTP_ACCEPT'] ?? '')),
        );

        $logDirectory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'logs';
        $logPath = $logDirectory . DIRECTORY_SEPARATOR . 'region-restrictions.log';

        if (! is_dir($logDirectory) && ! @mkdir($logDirectory, 0775, true) && ! is_dir($logDirectory)) {
            error_log('[region-restriction] Unable to create log directory: ' . $logDirectory);
            return;
        }

        $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($line === false) {
            error_log('[region-restriction] Unable to encode restriction log entry');
            return;
        }

        if (@file_put_contents($logPath, $line . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            error_log('[region-restriction] Unable to write restriction log: ' . $logPath);
        }
    }

    private function handleNotFound(): void
    {
        http_response_code(404);
        $this->container->get(ViewInterface::class)->render('error/404');
    }

    private function registerSegmentedGetRoutes(string $basePath, int $maxDepth, array $handler): void
    {
        $this->router->get($basePath, $handler);

        $segments = array();

        for ($depth = 1; $depth <= $maxDepth; $depth++) {
            $segments[] = '{p' . $depth . '}';
            $this->router->get($basePath . '/' . implode('/', $segments), $handler);
        }
    }

    private function respond(callable $callback): void
    {
        if (! $this->isHeadRequest()) {
            $callback();
            return;
        }

        ob_start();

        try {
            $callback();
        } finally {
            ob_end_clean();
        }
    }

    private function getDispatchMethod(): string
    {
        return $this->isHeadRequest()
            ? 'GET'
            : strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    }

    private function isPageRequestMethod(): bool
    {
        return in_array(
            strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')),
            array('GET', 'HEAD'),
            true,
        );
    }

    private function isHeadRequest(): bool
    {
        return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'HEAD';
    }

    private function handleError(\Throwable $e): void
    {
        ErrorHandler::report($e);
        http_response_code(500);

        if ($this->expectsJsonResponse()) {
            echo JsonResponse::error('Something went wrong. Please try again later.');
            return;
        }

        echo ErrorHandler::render500Page($e);
    }

    private function expectsJsonResponse(): bool
    {
        $acceptHeader = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
        $requestedWith = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));

        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET'
            || str_contains($acceptHeader, 'application/json')
            || $requestedWith === 'xmlhttprequest';
    }
}
