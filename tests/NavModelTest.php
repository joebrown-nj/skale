<?php

declare(strict_types=1);

use App\Models\NavModel;
use Doctrine\ORM\EntityManager;
use PHPUnit\Framework\TestCase;

final class NavModelTest extends TestCase
{
    public function testItAddsThirdLevelNavigationForSolutions(): void
    {
        $entityManager = $this->createMock(EntityManager::class);
        $model = new NavModel($entityManager);

        $items = array(
            array('id' => 2, 'parentId' => 0, 'url' => 'solutions', 'title' => 'Solutions', 'listingOrder' => 1, 'icon' => ''),
            array('id' => 42, 'parentId' => 2, 'url' => 'solutions/websites-and-conversion', 'title' => 'Websites & Conversion', 'listingOrder' => 10, 'icon' => ''),
            array('id' => 43, 'parentId' => 2, 'url' => 'solutions/automation-crm-and-integrations', 'title' => 'Automation, CRM & Integrations', 'listingOrder' => 20, 'icon' => ''),
            array('id' => 5, 'parentId' => 42, 'url' => 'solutions/website-design-and-development', 'title' => 'Website Design & Development', 'listingOrder' => 10, 'icon' => ''),
            array('id' => 6, 'parentId' => 42, 'url' => 'solutions/wordpress-development', 'title' => 'WordPress Development', 'listingOrder' => 20, 'icon' => ''),
            array('id' => 51, 'parentId' => 43, 'url' => 'solutions/workflow-automation', 'title' => 'Workflow Automation', 'listingOrder' => 10, 'icon' => ''),
        );

        $navigation = $model->getSubnavigation(
            $items,
            'solutions',
            '/solutions/website-design-and-development',
        );

        $this->assertCount(2, $navigation);
        $this->assertTrue($navigation[0]['isActive']);
        $this->assertFalse($navigation[1]['isActive']);
        $this->assertSame('/solutions/website-design-and-development', $navigation[0]['children'][0]['url']);
        $this->assertTrue($navigation[0]['children'][0]['isCurrent']);
    }

    public function testItTreatsACategoryRouteAsItsActiveCategory(): void
    {
        $entityManager = $this->createMock(EntityManager::class);
        $model = new NavModel($entityManager);

        $items = array(
            array('id' => 2, 'parentId' => 0, 'url' => 'solutions', 'title' => 'Solutions', 'listingOrder' => 1, 'icon' => ''),
            array('id' => 42, 'parentId' => 2, 'url' => 'solutions/websites-and-conversion', 'title' => 'Websites & Conversion', 'listingOrder' => 10, 'icon' => ''),
            array('id' => 5, 'parentId' => 42, 'url' => 'solutions/website-design-and-development', 'title' => 'Website Design & Development', 'listingOrder' => 10, 'icon' => ''),
        );

        $navigation = $model->getSubnavigation(
            $items,
            'solutions',
            '/solutions/websites-and-conversion',
        );

        $this->assertTrue($navigation[0]['isActive']);
        $this->assertTrue($navigation[0]['isCurrent']);
        $this->assertCount(1, $navigation[0]['children']);
    }

    public function testItBuildsBreadcrumbsFromMenuAncestors(): void
    {
        $entityManager = $this->createMock(EntityManager::class);
        $model = new NavModel($entityManager);

        $items = array(
            array('id' => 1, 'parentId' => 0, 'url' => '', 'title' => 'Home', 'pageTitle' => 'Welcome', 'icon' => ''),
            array('id' => 2, 'parentId' => 0, 'url' => 'solutions', 'title' => 'Solutions', 'pageTitle' => 'Solutions', 'icon' => ''),
            array('id' => 42, 'parentId' => 2, 'url' => 'solutions/websites-and-conversion', 'title' => 'Websites & Conversion', 'pageTitle' => 'Websites & Conversion', 'icon' => ''),
        );

        $breadcrumbs = $model->getBreadcrumbs(
            $items,
            'solutions/websites-and-conversion',
            'Websites & Conversion',
        );

        $this->assertSame('Home', $breadcrumbs[0]['title']);
        $this->assertSame('Solutions', $breadcrumbs[1]['title']);
        $this->assertSame('Websites & Conversion', $breadcrumbs[2]['title']);
        $this->assertTrue($breadcrumbs[2]['isCurrent']);
    }
}
