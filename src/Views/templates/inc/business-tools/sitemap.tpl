{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/business-tools.min.css" data-ajax-managed-stylesheet="true">

{include file="inc/business-tools/inc/nav.tpl"}

<main>
    <section class="hero section-pad">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="eyebrow text-info mb-3">Free website tools</div>
                    <h1 class="text-light display-5 fw-bold">Create an XML sitemap for your website.</h1>
                    <p class="lead">Discover public pages and generate a clean, search-engine-ready sitemap.</p>
                    <p class="text-white-50">The free preview scans up to {$data.previewLimit} pages.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="scan-card p-4 p-md-5">
                        <h2 class="h4 fw-bold">Generate your sitemap</h2>
                        <form id="sitemapScanForm" data-tool="xml-sitemap">
                            <label class="form-label fw-semibold" for="sitemap-url">Website URL</label>
                            <input class="form-control form-control-lg" id="sitemap-url" name="url" type="url" placeholder="https://yourwebsite.com" required>
                            <button class="btn btn-primary btn-lg w-100 mt-3" id="sitemapScanButton" type="submit"><i class="bi bi-diagram-3 me-2"></i>Generate My Sitemap</button>
                        </form>
                        <div id="sitemapScanMessage" class="small mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="sitemapProgressSection" class="container py-5" hidden aria-labelledby="sitemapProgressHeading">
        <h2 id="sitemapProgressHeading" class="h4">Analyzing your website…</h2>
        <p id="sitemapProgressText" role="status" aria-live="polite">Connecting to your website.</p>
        <div class="progress" role="progressbar" aria-label="Sitemap scan progress" id="sitemapProgressBar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div class="progress-bar progress-bar-striped progress-bar-animated" id="sitemapProgressFill" style="width:0%"></div>
        </div>
        <button type="button" id="sitemapCancelScan" class="btn btn-outline-secondary mt-3">Cancel request</button>
    </section>

    <section id="sitemapResults" class="section-pad soft" hidden>
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div><div class="eyebrow text-primary">Sitemap ready</div><h2 class="fw-bold">Your XML sitemap has been generated</h2><p id="sitemapReportUrl" class="text-secondary mb-0"></p></div>
                <span id="sitemapResultCount" class="badge text-bg-light fs-6"></span>
            </div>
            <div id="sitemapCoverageNotice" class="alert alert-info mt-4" role="status"></div>
            <p class="mt-4"><a id="sitemapDownload" class="btn btn-primary btn-lg" href="#" hidden><i class="bi bi-download me-2"></i>Download sitemap.xml</a></p>
            <div class="card report-cta p-4 mt-4" id="sitemapFullReportCard" hidden>
                <h2 class="h4">Need a complete sitemap?</h2>
                <p>Your website contains more pages than the free generator can crawl. Fill out this form and contact Skale to request a complete sitemap.</p>
                <form id="sitemapReportForm">
                    <input type="hidden" name="preview_token" id="sitemapReportToken">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="sitemap-name">Name</label><input class="form-control" id="sitemap-name" name="name" required maxlength="50"></div>
                        <div class="col-md-6"><label class="form-label" for="sitemap-email">Email</label><input class="form-control" id="sitemap-email" name="email" type="email" required maxlength="100"></div>
                        <div class="col-12"><label class="form-label" for="sitemap-company">Company <span class="fw-normal">(optional)</span></label><input class="form-control" id="sitemap-company" name="company" maxlength="100"></div>
                    </div>
                    {include file="inc/layout/cloudflare-turnstile.tpl"}
                    <button class="btn btn-primary btn-lg" type="submit">Email Me the Full Sitemap</button>
                    <div id="sitemapReportMessage" class="mt-3" role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </section>

    {include file="inc/business-tools/inc/explore-more-tools.tpl"}
</main>

{include file="inc/layout/footer.tpl"}
