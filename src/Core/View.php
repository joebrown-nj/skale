<?php

declare(strict_types=1);

namespace App\Core;

use App\Content\TemplateContentProvider;
use App\Core\Contracts\ViewInterface;
use App\Controllers\BreadcrumbController;
use Smarty\Smarty;

class View implements ViewInterface
{
    private Smarty $smarty;
    private ?string $uri = null;
    private ?string $p1 = null;
    private ?string $p2 = null;
    private ?string $p3 = null;
    private SiteDataCache $siteDataCache;
    private PageContextProvider $pageContextProvider;
    private array $user;

    public function __construct(
        Smarty $smarty,
        SiteDataCache $siteDataCache,
        PageContextProvider $pageContextProvider,
        private readonly TemplateContentProvider $templateContent,
        private readonly BreadcrumbController $breadcrumbController,
    ) {
        $this->smarty = $smarty;
        $this->smarty->caching = Smarty::CACHING_OFF;
        $this->smarty->setTemplateDir($_ENV['SMARTY_TEMPLATE_DIR']);
        $this->smarty->setCompileDir($_ENV['SMARTY_TEMPLATE_C_DIR']);
        $this->smarty->setConfigDir($_ENV['SMARTY_CONFIG']);
        $this->smarty->setCacheDir($_ENV['SMARTY_CACHE']);
        $this->smarty->assign('app_name', 'Skaleup');

        if ($_ENV['APP_ENV'] === 'prod') {
            $this->smarty->setCaching(Smarty::CACHING_LIFETIME_CURRENT);
            // Deployments update templates independently of the compiled cache.
            // Keep timestamp checks enabled so production never serves stale markup.
            $this->smarty->setCompileCheck(true);
        }

        $uri = strtok($_SERVER['REQUEST_URI'], '?');
        $this->uri = trim((string) $uri, '/');

        $pages = explode('/', $this->uri);
        $this->p1 = isset($pages[0]) ? $pages[0] : '';
        $this->p2 = isset($pages[1]) ? $pages[1] : '';
        $this->p3 = isset($pages[2]) ? $pages[2] : '';

        $this->siteDataCache = $siteDataCache;
        $this->pageContextProvider = $pageContextProvider;
        $this->user = $this->siteDataCache->getUserLocation();
    }

    public function getP1(): ?string
    {
        return $this->p1;
    }

    public function getP2(): ?string
    {
        return $this->p2;
    }

    public function getP3(): ?string
    {
        return $this->p3;
    }

    public function getUri(): ?string
    {
        return $this->uri;
    }

    public function getUser(): ?array
    {
        return $this->user;
    }

    public function render(string $view, array $data = array()): void
    {
        if (str_starts_with($view, 'inc/business-tools/')) {
            $this->smarty->setCaching(Smarty::CACHING_OFF);
        }
        $page = $this->pageContextProvider->resolve($this->uri);

        // $this->smarty->clearAllCache();
        $this->smarty->assign($this->siteDataCache->getSharedData());
        $this->smarty->assign('subnavigation', $this->siteDataCache->getSubnavigation($this->p1, $this->uri));
        $this->smarty->assign('page', $page);
        $this->smarty->assign('data', $data);
        $this->smarty->assign('breadcrumbs', $this->breadcrumbController->resolve(
            $this->uri ?? '',
            $data,
            $view,
        ));
        $this->smarty->assign('content', $this->templateContent->get($view, $this->p2));
        $this->smarty->assign('viewName', $view);
        $this->smarty->assign('isLandingRoute', $view === 'landing');
        $this->smarty->assign('header', isset($_GET['header']) ? $_GET['header'] : true);
        $this->smarty->assign('footer', isset($_GET['footer']) ? $_GET['footer'] : true);
        $this->smarty->assign('uri', $this->uri);
        $this->smarty->assign('p1', $this->p1);
        $this->smarty->assign('p2', $this->p2);
        $this->smarty->assign('p3', $this->p3);
        $canonicalPath = $data['seo']['canonical'] ?? '';
        if ($canonicalPath === '' && $this->p1 !== null) {
            $canonicalPath = implode('/', array_filter(array($this->p1, $this->p2, $this->p3), static fn (?string $segment): bool => $segment !== null && $segment !== ''));
        }
        $canonicalUrl = rtrim((string) ($_ENV['SITE_URL'] ?? ''), '/') . '/';
        if ($canonicalPath !== '') {
            $canonicalUrl .= ltrim((string) $canonicalPath, '/');
        }
        $this->smarty->assign('canonicalUrl', $canonicalUrl);

        if (isset($_GET['interests'])) {
            $this->smarty->assign('interests', explode(',', $_GET['interests']));
        }

        $this->smarty->display("$view.tpl");
    }
}
