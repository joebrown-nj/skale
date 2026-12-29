<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\PageContextProvider;
use App\Core\SiteDataCache;

class BreadcrumbController
{
    public function __construct(
        private readonly PageContextProvider $pageContextProvider,
        private readonly SiteDataCache $siteDataCache,
    ) {}

    public function resolve(string $uri, array $data = array(), ?string $pageType = null): array
    {
        $uri = trim($uri, '/');
        if($uri === '') return [];
        $currentTitle = null;

        if ($pageType === 'blog-detail' && isset($data['blogDetail'])) {
            $currentTitle = method_exists($data['blogDetail'], 'getTitle')
                ? $data['blogDetail']->getTitle()
                : (string) ($data['blogDetail']->title ?? '');
        } elseif ($pageType === 'portfolio-detail' && isset($data['portfolioItem'])) {
            $currentTitle = method_exists($data['portfolioItem'], 'getTitle')
                ? $data['portfolioItem']->getTitle()
                : (string) ($data['portfolioItem']->title ?? '');
        } else {
            $page = $this->pageContextProvider->resolve($uri);
            if ($page !== null && $page['menu'] !== null) {
                $currentTitle = method_exists($page['menu'], 'getTitle')
                    ? $page['menu']->getTitle()
                    : '';
            }
        }

        return $this->siteDataCache->getBreadcrumbs(
            $uri,
            $currentTitle !== '' ? $currentTitle : null,
        );
    }
}
