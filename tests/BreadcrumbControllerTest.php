<?php

declare(strict_types=1);

use App\Controllers\BreadcrumbController;
use App\Core\PageContextProvider;
use App\Core\SiteDataCache;
use App\Models\Entities\BlogEntity;
use App\Models\Entities\PageContentEntity;
use PHPUnit\Framework\TestCase;

final class BreadcrumbControllerTest extends TestCase
{
    public function testBlogDetailUsesOnlyBlogTitleOverride(): void
    {
        $pageContext = $this->createMock(PageContextProvider::class);
        $siteDataCache = $this->createMock(SiteDataCache::class);
        $blog = (new BlogEntity())->setTitle('Database-backed Blog Title');

        $pageContext->expects($this->never())->method('resolve');
        $siteDataCache->expects($this->once())
            ->method('getBreadcrumbs')
            ->with('blog/2026-12-29/example', 'Database-backed Blog Title')
            ->willReturn(array(array('title' => 'Database-backed Blog Title')));

        $controller = new BreadcrumbController($pageContext, $siteDataCache);

        $this->assertSame(
            array(array('title' => 'Database-backed Blog Title')),
            $controller->resolve(
                'blog/2026-12-29/example',
                array('blogDetail' => $blog),
                'blog-detail',
            ),
        );
    }

    public function testPageBreadcrumbUsesPageContentTableTitle(): void
    {
        $pageContext = $this->createMock(PageContextProvider::class);
        $siteDataCache = $this->createMock(SiteDataCache::class);
        $content = (new PageContentEntity())->setTitle('Database Page Title');

        $pageContext->expects($this->once())
            ->method('resolve')
            ->with('solutions/example')
            ->willReturn(array('menu' => null, 'content' => $content));
        $siteDataCache->expects($this->once())
            ->method('getBreadcrumbs')
            ->with('solutions/example', 'Database Page Title')
            ->willReturn(array(array('title' => 'Database Page Title')));

        $controller = new BreadcrumbController($pageContext, $siteDataCache);

        $this->assertSame(
            array(array('title' => 'Database Page Title')),
            $controller->resolve(
                'solutions/example',
                array('serviceDetail' => null),
                'service-detail',
            ),
        );
    }
}
