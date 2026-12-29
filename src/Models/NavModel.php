<?php

namespace App\Models;

use Doctrine\ORM\EntityManager;
use App\Models\Entities\MenuEntity;

class NavModel
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
        // $this->printNavTree();die;
    }

    public function getNav(string $menuLocation, int $parent = 0): array
    {
        $repository = $this->entityManager->getRepository(MenuEntity::class);

        $navItems = $repository->createQueryBuilder('m')
            ->where('m.menuLocation = :menuLocation and m.active = :active')
            ->setParameter('menuLocation', $menuLocation)
            ->setParameter('active', 1)
            ->orderBy('m.parentId', 'ASC')
            ->addOrderBy('m.listingOrder', 'ASC')
            ->getQuery()
            ->getArrayResult();

        $itemsByParent = array();

        foreach ($navItems as $item) {
            $itemsByParent[$item['parentId']][] = $item;
        }

        return $this->buildNavTree((int) $parent, $itemsByParent);
    }

    public function printNavTree(): void
    {
        $repository = $this->entityManager->getRepository(MenuEntity::class);
        $sub = $repository->createQueryBuilder('m')
        ->where('m.parentId = :parentId and m.active = :active')
        ->setParameter('parentId', 2)
        ->setParameter('active', 1);

        $r = $repository->createQueryBuilder('m')
            ->select('m.id, m.parentId, m.title, m.url')
            ->where('m.parentId IN (:subIds) OR m.parentId = :parentId')
            ->andWhere('m.active = :active')
            ->setParameter('active', 1)
            ->setParameter('subIds', $sub->getQuery()->getResult())
            ->setParameter('parentId', 2)
            ->orderBy('m.parentId', 'ASC')
            ->addOrderBy('m.listingOrder', 'ASC')
            ->getQuery()
            ->getArrayResult();

        foreach ($r as $item) {
            $itemsByParent[$item['parentId']][] = $item;
            $parents[$item['id']] = $item;
        }

        foreach ($itemsByParent as $parentId => $items) {
            if(!$parents[$parentId]) continue;
            echo "<b>title: {$parents[$parentId]['title']} url: {$parents[$parentId]['url']}</b><br>";
            echo "<ul>";
            foreach ($items as $item) {
                echo "<li>title: {$item['title']} url: {$item['url']}</li>";
            }
            echo "</ul>";
            echo "<hr>";
        }
        die;
    }

    public function getAllNav(): array
    {
        $repository = $this->entityManager->getRepository(MenuEntity::class);

        $navItems = $repository->createQueryBuilder('m')
            ->leftJoin('m.pageContent', 'p')
            ->addSelect('p')
            ->where('m.active = :active')
            ->setParameter('active', true)
            ->getQuery()
            ->getResult();

        $items = array();
        foreach ($navItems as $menu) {
            if (!$menu instanceof MenuEntity) {
                continue;
            }

            $pageContent = $menu->getPageContent();
            $items[] = array(
                'id' => $menu->getId(),
                'title' => $menu->getTitle(),
                'url' => $menu->getUrl(),
                'class' => $menu->getClass() ?? '',
                'icon' => $menu->getIcon() ?? '',
                'pageContentId' => $menu->getPageContentId(),
                'pageTitle' => $pageContent instanceof \App\Models\Entities\PageContentEntity
                    ? $pageContent->getTitle()
                    : '',
                'parentId' => $menu->getParentId(),
                'listingOrder' => $menu->getListingOrder(),
                'menuLocation' => $menu->getMenuLocation(),
            );
        }

        return $items;
    }

    public function getBreadcrumbs(array $items, string $currentPath, ?string $currentTitle = null): array
    {
        $currentPath = trim($currentPath, '/');
        $itemsById = array();
        $itemsByUrl = array();

        foreach ($items as $item) {
            $id = (int) ($item['id'] ?? 0);
            $url = trim((string) ($item['url'] ?? ''), '/');
            $itemsById[$id] = $item;
            $itemsByUrl[$url] = $item;
        }

        $chain = array();
        $home = $itemsByUrl[''] ?? null;
        if ($home === null) {
            foreach ($items as $item) {
                if ((int) ($item['parentId'] ?? -1) === 0 && trim((string) ($item['url'] ?? ''), '/') === '') {
                    $home = $item;
                    break;
                }
            }
        }
        if ($home !== null) {
            $chain[] = array(
                'title' => (string) $home['title'],
                'url' => '/',
                'isCurrent' => $currentPath === '',
            );
        }

        $currentItem = $itemsByUrl[$currentPath] ?? null;
        if ($currentItem === null && $currentPath !== '') {
            $matchLength = -1;
            foreach ($items as $item) {
                $url = trim((string) ($item['url'] ?? ''), '/');
                if ($url === '' || (!str_starts_with($currentPath . '/', $url . '/') && $currentPath !== $url)) {
                    continue;
                }
                if (strlen($url) > $matchLength) {
                    $matchLength = strlen($url);
                    $currentItem = $item;
                }
            }
        }

        if ($currentItem !== null) {
            $branch = array();
            $item = $currentItem;
            while ($item !== null) {
                $branch[] = $item;
                $parentId = (int) ($item['parentId'] ?? 0);
                $item = $parentId > 0 ? ($itemsById[$parentId] ?? null) : null;
            }

            $branch = array_reverse($branch);
            foreach ($branch as $item) {
                $url = trim((string) ($item['url'] ?? ''), '/');
                if ($url === '') {
                    continue;
                }

                $isCurrent = $url === $currentPath;
                $title = $isCurrent
                    ? (string) ($currentTitle ?: ($item['pageTitle'] ?: $item['title']))
                    : (string) $item['title'];

                $chain[] = array(
                    'title' => $title,
                    'url' => '/' . $url,
                    'isCurrent' => $isCurrent,
                );
            }

            if ($currentPath !== '' && trim((string) ($currentItem['url'] ?? ''), '/') !== $currentPath) {
                $chain[] = array(
                    'title' => (string) ($currentTitle ?: ''),
                    'url' => '/' . $currentPath,
                    'isCurrent' => true,
                );
            }
        } elseif ($currentPath !== '' && $currentTitle !== null && trim($currentTitle) !== '') {
            $chain[] = array(
                'title' => $currentTitle,
                'url' => '/' . $currentPath,
                'isCurrent' => true,
            );
        }

        return $chain;
    }

    public function getSubnavigation(array $items, string $section, string $currentPath): array
    {
        $parentIds = array();
        foreach ($items as $item) {
            if (trim((string) parse_url($item['url'], PHP_URL_PATH), '/') === $section) {
                $parentIds[$item['id']] = true;
            }
        }

        $children = array();
        foreach ($items as $item) {
            if (!isset($parentIds[$item['parentId']])) {
                continue;
            }

            $url = trim($item['url']);
            if ($url === '' || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|\\\\)~i', $url)) {
                continue;
            }

            $itemPath = trim((string) parse_url($url, PHP_URL_PATH), '/');
            $item['url'] = '/' . ltrim($itemPath, '/');
            $item['isCurrent'] = $itemPath === trim($currentPath, '/');
            $item['isActive'] = false;
            $item['children'] = array();
            $children[] = $item;
        }

        usort($children, static fn(array $a, array $b): int =>
            [$a['listingOrder'], $a['id']] <=> [$b['listingOrder'], $b['id']]
        );

        $activeCategoryId = null;
        foreach ($children as $index => $category) {
            if ($category['isCurrent']) {
                $activeCategoryId = (int) $category['id'];
                break;
            }
        }

        if ($activeCategoryId === null) {
            foreach ($children as $category) {
                foreach ($items as $item) {
                    if ((int) $item['parentId'] !== (int) $category['id']) {
                        continue;
                    }

                    $url = trim($item['url']);
                    $itemPath = trim((string) parse_url($url, PHP_URL_PATH), '/');
                    if ($itemPath !== trim($currentPath, '/')) {
                        continue;
                    }

                    $activeCategoryId = (int) $category['id'];
                    break 2;
                }
            }
        }

        foreach ($children as $index => &$category) {
            $category['isActive'] = (int) $category['id'] === $activeCategoryId;
            $grandchildren = array();

            foreach ($items as $item) {
                if ((int) $item['parentId'] !== (int) $category['id']) {
                    continue;
                }

                $url = trim($item['url']);
                if ($url === '' || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|\\\\)~i', $url)) {
                    continue;
                }

                $itemPath = trim((string) parse_url($url, PHP_URL_PATH), '/');
                $item['url'] = '/' . ltrim($itemPath, '/');
                $item['isCurrent'] = $itemPath === trim($currentPath, '/');
                $grandchildren[] = $item;
            }

            usort($grandchildren, static fn(array $a, array $b): int =>
                [$a['listingOrder'], $a['id']] <=> [$b['listingOrder'], $b['id']]
            );
            $category['children'] = $grandchildren;
        }
        unset($category);

        return $children;
    }

    private function buildNavTree(int $parentId, array $itemsByParent): array
    {
        $navItems = $itemsByParent[$parentId] ?? array();
        $tree = array();

        foreach ($navItems as $item) {
            $children = $this->buildNavTree((int) $item['id'], $itemsByParent);
            $item['children'] = $children === array() ? '' : $children;
            $tree[] = $item;
        }

        return $tree;
    }
}
