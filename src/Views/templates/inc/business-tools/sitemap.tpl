{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/business-tools.min.css" data-ajax-managed-stylesheet="true">


<main>
    {include file="inc/layout/tool-breadcrumb.tpl" breadcrumbTitle="XML Sitemap Generator"}
    <section class="hero section-pad">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="eyebrow text-info mb-3">Free website tools</div>
                    <h1 class="text-light display-5 fw-bold">Create an XML sitemap for your website.</h1>
                    <p class="text-white lead">Discover public pages and generate a clean, search-engine-ready sitemap.</p>
                    <p class="text-white">The free preview scans up to {$data.previewLimit} pages.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="scan-card p-4 p-md-5">
                        <h2 class="h4 fw-bold">Generate your sitemap</h2>
                        <form id="sitemapScanForm" data-tool="xml-sitemap">
                            <label class="form-label fw-semibold" for="sitemap-url">Website URL</label>
                            <input class="form-control form-control-lg" id="sitemap-url" name="url" type="text" inputmode="url" autocomplete="url" placeholder="yourwebsite.com" required>
                            <button class="btn btn-primary btn-lg w-100 mt-3" id="sitemapScanButton" type="submit"><i class="bi bi-diagram-3 me-2"></i>Generate My Sitemap</button>
                        </form>
                        <div id="sitemapScanMessage" class="alert alert-danger small mt-3" role="status" aria-live="polite" hidden></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="sitemapProgressSection" class="container py-5" hidden aria-labelledby="sitemapProgressHeading">
        <div class="eyebrow text-primary">Analyzing</div>
        <h2 id="sitemapProgressHeading">Analyzing your website…</h2>
        <p id="sitemapProgressText" role="status" aria-live="polite">Connecting to your website.</p>
        <div class="progress" role="progressbar" aria-label="Sitemap scan progress" id="sitemapProgressBar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div class="progress-bar progress-bar-striped progress-bar-animated" id="sitemapProgressFill" style="width:0%"></div>
        </div>
        <button type="button" id="sitemapCancelScan" class="btn btn-outline-secondary mt-3">Cancel request</button>
    </section>

    <section id="sitemapResults" class="section-pad soft" hidden>
        <div class="container">
            {* <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"> *}
            <div>
                <div class="eyebrow text-primary">Sitemap ready</div>
                <h2 class="fw-bold">Your XML sitemap has been generated</h2>
                <p id="sitemapReportUrl" class="text-secondary mb-0"></p>
                {* <p id="sitemapResultCount" class="badge text-bg-light fs-6"></p> *}
            </div>
            {* <span id="sitemapResultCount" class="badge text-bg-light fs-6"></span> *}
            {* </div> *}

            <div id="sitemapCoverageNotice" class="alert alert-info mt-4" role="status"></div>

            <p class="mt-4">
                <a id="sitemapDownload" class="btn btn-primary btn-lg" href="#" hidden>
                    <i class="bi bi-download me-2"></i>Download sitemap.xml
                </a>
            </p>

            <div class="container py-5">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-8">
                        <div class="eyebrow text-primary">Need help getting your website found?</div>
                        <h2 class="fw-bold">Generating a sitemap is only one part of making your website discoverable.</h2>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm p-4">
                            <h3>Skale can help you:</h3>
                            <ul>
                                <li>Configure your sitemap</li>
                                <li>Identify website issues</li>
                                <li>Improve your search visibility</li>
                            </ul>
                            <a href="{$smarty.ENV.SITE_URL}contact" aria-label="XML Sitemap - Improve my website's visibility" class="mbtn btn btn-primary mt-3">Improve my website's visibility</a>
                        </div>
                    </div>
                </div>
            </div>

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

    <section class="section-pad">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-7">
                    <div class="eyebrow text-primary">Sitemap guide</div>
                    <h2 class="fw-bold">What an XML sitemap does for search engines</h2>
                    <p>An XML sitemap gives search engines a machine-readable list of URLs you want crawled and indexed. It is especially useful for large sites, recently published pages and pages that are difficult to discover through internal links.</p>
                    <h3 class="h5 mt-4">Before submitting a sitemap</h3>
                    <ul class="lh-lg">
                        <li>Include canonical, indexable URLs rather than redirects, duplicate pages or filtered result pages.</li>
                        <li>Exclude private, staging, login, cart, checkout and internal search URLs.</li>
                        <li>Use <code>https://</code> URLs consistently with the preferred domain and canonical tags.</li>
                        <li>Submit the sitemap in Google Search Console or Bing Webmaster Tools and keep it updated.</li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm p-4">
                        <h3 class="h5">After generating your sitemap</h3>
                        <ol class="lh-lg mb-0">
                            <li>Upload <code>sitemap.xml</code> to the website root.</li>
                            <li>Reference it in <code>robots.txt</code> as <code>Sitemap: https://yourdomain.com/sitemap.xml</code>.</li>
                            <li>Submit the sitemap URL to major search engines.</li>
                            <li>Remove or redirect broken and obsolete pages before resubmitting.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {include file="inc/business-tools/inc/explore-more-tools.tpl"}
</main>

{include file="inc/layout/footer.tpl"}
