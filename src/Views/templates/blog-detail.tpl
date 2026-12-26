{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/blog.min.css" data-ajax-managed-stylesheet="true">

<nav aria-label="Breadcrumb" class="bg-white border-bottom">
    <div class="container py-2">
        <ol class="breadcrumb mb-0 small" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="{$smarty.ENV.SITE_URL}"><span itemprop="name">Home</span></a><meta itemprop="position" content="1"></li>
            <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="{$smarty.ENV.SITE_URL}/blog"><span itemprop="name">Blog</span></a><meta itemprop="position" content="2"></li>
            <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><span itemprop="name">{$data.blogDetail->title|escape:'html'}</span><meta itemprop="position" content="3"></li>
        </ol>
    </div>
</nav>

<section class="bg-dark text-white py-5" style="{$data.blogDetail->heroStyle}">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="text-uppercase fw-semibold small text-success d-block mb-3">{$data.blogDetail->category}</span>
                <h1 class="display-4 fw-bold mb-4 text-light">{$data.blogDetail->title}</h1>
                <p class="lead text-secondary mb-4">{$data.blogDetail->shortText}</p>
            </div>

            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="150">
                <img src="{$smarty.ENV.WEB_ROOT}images/{$data.blogDetail->image}" class="img-fluid rounded-4 shadow-sm" alt="{$data.blogDetail->title}">
            </div>
        </div>
    </div>
</section>

<section class="article py-5">
    {$data.blogDetail->content}

    <aside class="container mt-5">
        <div class="card border-0 shadow-sm p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="eyebrow text-primary">Estimate the opportunity</div>
                    <h2 class="h3 fw-bold">Calculate the value of automating a manual workflow</h2>
                    <p class="mb-0 text-secondary">Use Skale free automation ROI calculator to estimate recovered hours, labor value and payback.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-primary" href="/business-tools/automation-roi-calculator">Calculate Automation ROI</a>
                </div>
            </div>
        </div>
    </aside>

    <div class="article-progress-wrapper">
        <div class="progress article-progress" role="progressbar" aria-label="{$content.aria_label_article_reading_progress}" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar" id="article-progress-bar">{$content.text_completed}</div>
        </div>
    </div>
</section>

{include file="inc/layout/footer.tpl"}
