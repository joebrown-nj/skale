{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/business-tools.min.css" data-ajax-managed-stylesheet="true">


<main>
    <section class="hero section-pad">
        <div class="container" data-aos="fade-up">
            <div class="eyebrow text-info mb-3">Free business tools</div>
            <h1 class="text-light display-5 fw-bold">Find what's holding your business back.</h1>
            <p class="text-white lead mx-auto">Discover hidden website problems, identify opportunities to reduce costs, and make smarter technology decisions with our free interactive business tools.</p>

            <div class="hero-points aos-init aos-animate" data-aos="fade-up" data-aos-delay="225">
                <span class="hero-point">&check; Free to use</span>
                <span class="hero-point">&check; No account required</span>
                <span class="hero-point">&check; Actionable insights</span>
            </div>
        </div>
    </section>

    {* <section class="section-pad soft">
    <div class="container">
    <div class="row g-4">
    <div class="col-md-6" data-aos="fade-up">
    <div class="card h-100 p-4">
    <i class="bi bi-exclamation-octagon feature-icon"></i>
    <h2 class="h3 mt-3">HTTP Error Checker</h2>
    <p>Scan up to {$data.previewLimit} pages for broken links, missing resources, access restrictions and server errors.</p>
    <a class="mbtn mt-auto stretched-link" href="/business-tools/http-error-checker">Check a website <i class="bi bi-arrow-right"></i></a>
    </div>
    </div>
    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
    <div class="card h-100 p-4">
    <i class="bi bi-diagram-3 feature-icon"></i>
    <h2 class="h3 mt-3">XML Sitemap Generator</h2>
    <p>Discover public pages, preview the results and download a search-engine-ready XML sitemap.</p>
    <a class="mbtn mt-auto stretched-link" href="/business-tools/xml-sitemap-generator">Build a sitemap <i class="bi bi-arrow-right"></i></a>
    </div>
    </div>
    </div>
    </div>
    </section> *}

    {include file="inc/business-tools/inc/explore-more-tools.tpl"}
</main>

{include file="inc/layout/footer.tpl"}
