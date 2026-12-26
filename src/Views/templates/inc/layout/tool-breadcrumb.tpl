<nav aria-label="Breadcrumb" class="bg-white border-bottom">
    <div class="container py-2">
        <ol class="breadcrumb mb-0 small" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a class="mbtn" aria-label="Breadcrumb Home on business tools page" itemprop="item" href="{$smarty.ENV.SITE_URL}">
                    <span itemprop="name">Home</span>
                </a>
                <meta itemprop="position" content="1">
            </li>
            <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a class="mbtn" aria-label="Breadcrumb Business Tools on business tools page" itemprop="item" href="{$smarty.ENV.SITE_URL}/business-tools">
                    <span itemprop="name">Business Tools</span>
                </a>
                <meta itemprop="position" content="2">
            </li>
            <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span itemprop="name">{$breadcrumbTitle|escape:'html'}</span>
                <meta itemprop="position" content="3">
            </li>
        </ol>
    </div>
</nav>
