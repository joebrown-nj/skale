{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/business-tools.min.css" data-ajax-managed-stylesheet="true">

{* <main class="business-tools-page">
<section class="tools-hero section-space-sm">
<div class="container">
<a class="tools-kicker" href="/business-tools">Free business tools</a>
{if !$data.tool}
<h1>Practical website tools, free to use</h1>
<p class="lead">Find broken website resources or create a clean XML sitemap. No account is needed for your first {$data.previewLimit} pages.</p>
{elseif $data.tool == 'http-errors'}
<h1>HTTP error checker</h1>
<p class="lead">Crawl your website and find broken pages, links, images, scripts, and stylesheets.</p>
{else}
<h1>XML sitemap generator</h1>
<p class="lead">Discover your public pages and generate a search-engine-ready XML sitemap.</p>
{/if}
</div>
</section>

<section class="container section-space-sm pt-0">
{if !$data.tool}
<div class="row g-4 tool-cards">
<div class="col-md-6">
<a class="tool-card" href="/business-tools/http-error-checker">
<i class="bi bi-exclamation-octagon"></i><h2>HTTP error checker</h2>
<p>Spot 4xx and 5xx responses and see where each broken resource was found.</p><span>Check a website <i class="bi bi-arrow-right"></i></span>
</a>
</div>
<div class="col-md-6">
<a class="tool-card" href="/business-tools/xml-sitemap-generator">
<i class="bi bi-diagram-3"></i><h2>XML sitemap generator</h2>
<p>Crawl your public pages, preview the results, and request the sitemap file.</p><span>Build a sitemap <i class="bi bi-arrow-right"></i></span>
</a>
</div>
</div>
{else}
<div class="tool-workspace" data-business-tool="{$data.tool|escape:'html'}" data-preview-limit="{$data.previewLimit}">
<form id="tool-run-form" class="tool-run-form" method="post" action="/business-tools/run">
<label for="website-url">Website URL</label>
<div class="input-group input-group-lg">
<input class="form-control" id="website-url" name="url" type="url" placeholder="https://example.com" required>
<button class="btn btn-skale" type="submit">Crawl website</button>
</div>
<p class="form-text">The free preview crawls up to {$data.previewLimit} pages. Crawls can take a few minutes.</p>
</form>

<div id="tool-status" class="tool-status" hidden aria-live="polite"></div>
<section id="tool-results" hidden>
<section id="health-summary" class="health-report" hidden aria-labelledby="health-report-title">
<span class="eyebrow">Website health report</span>
<h2 id="health-report-title">Your Website Health Report</h2>
<p id="health-report-domain" class="health-report-domain"></p>
<div id="health-metrics" class="health-metrics"></div>
<h3>Issues requiring your attention</h3>
<div id="issue-summary" class="issue-summary"></div>
<div class="business-impact">
<h3>What does this mean for your business?</h3>
<p>Broken website resources can frustrate visitors, interrupt customer journeys and make important content harder for search engines to discover. We recommend investigating the high-priority issues first.</p>
</div>
</section>
<div class="results-heading">
<div>
<span class="eyebrow">Preview results</span>
<h2 id="result-title">Your report</h2>
</div>
<span id="result-count" class="result-count"></span>
</div>

<div class="table-responsive">
<table class="table">
<thead id="result-head"></thead>
<tbody id="result-body"></tbody>
</table>
</div>

<aside id="repair-cta" class="repair-cta" hidden>
<div>
<span class="eyebrow">Practical website support</span>
<h2>Found problems? Let's get them fixed.</h2>
<p>You don't necessarily need a new website. Many website problems can be resolved with targeted improvements to your existing website.</p>
<p>Skale can help you understand which issues matter most and what it would take to resolve them.</p>
</div>
<a class="btn btn-skale btn-lg" href="/contact">Talk to Skale about these issues</a>
</aside>

<div class="alert alert-info full-report-notice" role="status">
This is a limited preview, not the full report. You can view and download the preview now. To receive the full report by email, fill out the form below.
</div>

<p>
<a id="preview-download" class="btn btn-outline-dark btn-lg" href="#" hidden>
<i class="bi bi-download me-2"></i>Download preview {if $data.tool == 'http-errors'}CSV{else}XML{/if}
</a>
</p>

<div class="unlock-panel">
<div>
<h2 class="text-light">Request the full report</h2>
<p>Submit your contact information and we will generate the full report locally and email it to you.</p>
</div>
<form id="tool-unlock-form">
<input type="hidden" name="preview_token" id="preview-token">
<div class="row g-3"><div class="col-md-6"><label for="tool-name">Name</label><input class="form-control" id="tool-name" name="name" required maxlength="50"></div><div class="col-md-6"><label for="tool-email">Email</label><input class="form-control" id="tool-email" name="email" type="email" required maxlength="100"></div><div class="col-12"><label for="tool-company">Company <span>(optional)</span></label><input class="form-control" id="tool-company" name="company" maxlength="100"></div></div>
{include file="inc/layout/cloudflare-turnstile.tpl"}
<button class="btn btn-skale btn-lg" type="submit">Email me the full report</button>
</form>
</div>
</section>
</div>
{/if}
</section>
</main> *}

{include file="inc/business-tools/inc/nav.tpl"}

<main>
    <section class="hero section-pad">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item">
                        <a aria-label="View Business Tools" class="text-white" href="/business-tools/">Business Tools</a>
                    </li>
                    <li class="breadcrumb-item text-white active" aria-current="page">
                        HTTP Error Checker
                    </li>
                </ol>
            </nav>

            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="eyebrow text-info mb-3">Free website tools</div>

                    <h1 class="text-light display-5 fw-bold mb-3">Find website problems before your customers do.</h1>
                    <p class="lead">Free Website Error &amp; Broken Link Checker</p>
                    <p class="text-white-50">Discover broken links, missing resources and server errors that could interrupt your customers' experience.</p>
                    <div class="d-flex flex-wrap gap-3 small">
                        <span><i class="bi bi-check-circle me-1"></i>Free to use</span>
                        <span><i class="bi bi-check-circle me-1"></i>No account required</span>
                        <span><i class="bi bi-check-circle me-1"></i>Up to 50 pages</span>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="scan-card p-4 p-md-5">
                        <h2 class="h4 fw-bold">Check your website</h2>
                        <p class="text-secondary">Enter a public website address to get started.</p>

                        <form id="scanForm" data-tool="{$data.tool|default:'http-errors'|escape:'html'}">
                            <label for="website" class="form-label fw-semibold">Website URL</label>
                            <input class="form-control form-control-lg" id="website" name="url" type="url" placeholder="https://yourwebsite.com" required>
                            <button class="btn btn-primary btn-lg w-100 mt-3" id="scanButton" type="submit">
                                <i class="bi bi-search me-2"></i>Scan My Website
                            </button>
                            <p class="small text-secondary mt-3 mb-0">Scans may take several minutes. Only public, discoverable pages are checked.</p>
                        </form>

                        <div id="scanMessage" class="small mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="progressSection" class="container py-5" hidden aria-labelledby="progressHeading">
        <h2 id="progressHeading" class="h4">Analyzing your website…</h2>
        <p id="progressText" role="status" aria-live="polite">Connecting to your website.</p>
        <div class="progress" role="progressbar" aria-label="Scan progress" id="progressBar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div class="progress-bar progress-bar-striped progress-bar-animated" id="progressFill" style="width:0%"></div>
        </div>
        <button type="button" id="cancelScan" class="btn btn-outline-secondary mt-3">Cancel request</button>
    </section>

    <section id="results" class="section-pad soft" hidden aria-labelledby="reportHeading">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="eyebrow text-primary">Scan results</div>
                    <h2 id="reportHeading" class="fw-bold">Your website error report</h2>
                    <p id="reportUrl" class="text-secondary mb-0"></p>
                </div>
                <button class="btn btn-outline-primary" id="downloadCsv"><i class="bi bi-download me-2"></i>Download CSV</button>
            </div>

            <div id="coverageNotice" class="alert alert-info" role="status"></div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="metric">Pages scanned<strong id="pagesCount">0</strong></div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="metric">Resources checked<strong id="resourceCount">0</strong></div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="metric">Successful requests<strong class="text-success" id="successCount">0</strong></div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="metric">Issues to review<strong class="text-danger" id="issueCount">0</strong></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 mb-4">
                <h3 class="h5">What should you fix first?</h3>
                <p id="recommendation" class="mb-0"></p>
            </div>

            <div class="card border-0 shadow-sm p-3 p-md-4">
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md">
                        <h3 class="h5 mb-0">Detailed findings</h3>
                    </div>

                    <div class="col-md-4"><label for="filter" class="form-label small">Filter results</label><select id="filter" class="form-select">
                            <option value="all">All findings</option>
                            <option value="4">4xx responses</option>
                            <option value="5">5xx responses</option>
                            <option value="other">Other / unverified</option>
                    </select></div>
                    <div class="col-md-4"><label for="searchResults" class="form-label small">Search URLs</label><input id="searchResults" class="form-control" type="search" placeholder="Search findings"></div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Affected URL</th>
                                <th>Found on</th>
                                <th>Recommended action</th>
                            </tr>
                        </thead>
                        <tbody id="resultRows"></tbody>
                    </table>
                </div>
                <p id="emptyResults" class="text-secondary" hidden>No matching findings.</p>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-lg-6" id="fullReportCard" hidden>
                    <div class="card report-cta h-100 p-4">
                        <h3 class="h4">Get your complete report</h3>
                        <p>Request an extended crawl and detailed findings by email.</p>

                        <form id="reportForm">
                            <input type="hidden" name="preview_token" id="reportToken">
                            <label for="reportName" class="form-label">Name</label><input id="reportName" name="name" type="text" class="form-control mb-3" required maxlength="50">
                            <label for="reportEmail" class="form-label">Email address</label><input id="reportEmail" name="email" type="email" class="form-control" required maxlength="100">
                            <div class="form-check my-3"><input class="form-check-input" type="checkbox" id="helpRequested" name="help_requested" value="1"><label class="form-check-label" for="helpRequested">I'd also like help resolving the issues.</label></div>
                            {include file="inc/layout/cloudflare-turnstile.tpl"}
                            <button class="btn btn-primary" type="submit">Request My Free Report</button>
                            <p class="small text-secondary mt-2">Your email will be used to respond to this request.</p>
                            <div id="reportMessage" role="status" aria-live="polite"></div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card report-cta h-100 p-4">
                        <h3 class="h4" id="helpHeading">Found problems? Let's get them fixed.</h3>
                        <p id="helpCopy">You may not need a new website. Targeted repairs can make a meaningful difference.</p>
                        <a aria-label="Get Help With My Website" id="helpLink" class="mbtn btn btn-outline-primary align-self-start" href="https://skaleup.it.com/contact">Get Help With My Website</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="eyebrow text-primary">Know what is working</div>
                    <h2 class="fw-bold">What does the HTTP Error Checker look for?</h2>
                    <p class="text-secondary">A website can look fine on the surface while individual pages and resources fail behind the scenes.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card h-100 p-4"><i class="bi bi-link-45deg feature-icon"></i>
                        <h3 class="h5 mt-3">Broken links</h3>
                        <p class="mb-0">Identify unavailable pages that could prevent visitors from finding information or contacting your business.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 p-4"><i class="bi bi-image feature-icon"></i>
                        <h3 class="h5 mt-3">Missing resources</h3>
                        <p class="mb-0">Find failed image, stylesheet and script requests where supported by the crawler.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 p-4"><i class="bi bi-server feature-icon"></i>
                        <h3 class="h5 mt-3">Server errors</h3>
                        <p class="mb-0">Discover unsuccessful HTTP responses that may indicate hosting or application problems.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad soft">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="eyebrow text-primary">Understand your results</div>
                    <h2 class="fw-bold">Small website errors can become bigger business problems.</h2>
                    <p>Broken pages can frustrate customers, interrupt navigation and make content harder to discover. Not every failed request is a defect: some sites intentionally restrict automated access.</p>
                    <a href="https://skaleup.it.com/website-rescue"  aria-label="Explore Website Rescue" class="mbtn btn btn-outline-primary">Explore Website Rescue</a>
                </div>

                <div class="col-lg-7" data-aos="fade-up">
                    <div class="table-responsive">
                        <table class="table table-bordered bg-white">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Meaning</th>
                                    <th>What to do</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>404</td>
                                    <td>Not found</td>
                                    <td>Restore the resource, correct the link or redirect it appropriately.</td>
                                </tr>
                                <tr>
                                    <td>403</td>
                                    <td>Access denied</td>
                                    <td>Review permissions and automated access restrictions.</td>
                                </tr>
                                <tr>
                                    <td>429</td>
                                    <td>Too many requests</td>
                                    <td>Retry later; review rate limits.</td>
                                </tr>
                                <tr>
                                    <td>500</td>
                                    <td>Server error</td>
                                    <td>Investigate application and server logs.</td>
                                </tr>
                                <tr>
                                    <td>503</td>
                                    <td>Service unavailable</td>
                                    <td>Check hosting, maintenance and capacity.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="eyebrow text-primary">Frequently asked questions</div>
                    <h2 class="fw-bold">A few things to know before you scan.</h2>
                </div>
                <div class="col-lg-8" data-aos="fade-up">
                    <div class="accordion" id="faq">
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq0" aria-expanded="false" aria-controls="faq0">Is the website error checker free?</button></h3>
                            <div id="faq0" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body">Yes. The online scan is limited to 50 discoverable pages. If additional pages are found, you can request an extended report.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">Does the checker find every website problem?</button></h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body">No. It checks HTTP responses for discovered URLs and supported resources. It does not verify every interactive feature, form submission, security issue or visual defect.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">Can broken links affect SEO?</button></h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body">Broken links may interfere with navigation and search engine discovery. Their impact depends on the affected URLs and their importance.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">Why are some pages blocked or unavailable?</button></h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body">Websites may restrict crawlers, require authentication or rate-limit requests. A failed crawler request does not always mean a page is broken for customers.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">What happens if my website has more than 50 pages?</button></h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body">You can request an extended report when additional unscanned pages are discovered. Very large websites may require a separately scoped crawl.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">Can Skale help fix the problems?</button></h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body">Yes. Skale offers website troubleshooting, repair and optimization services. You can request assistance directly from your report.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad soft">
        <div class="container" data-aos="fade-up">
            <div class="eyebrow text-primary">More free business tools</div>
            <h2 class="fw-bold mb-4">Keep improving your website.</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 p-4"><i class="bi bi-diagram-3 feature-icon"></i>
                        <h3 class="h4 mt-3">XML Sitemap Generator</h3>
                        <p>Help search engines discover your important pages with a downloadable XML sitemap.</p>
                        <a aria-label="Generate My Sitemap" class="mbtn mt-auto" href="https://skaleup.it.com/business-tools/xml-sitemap-generator">Generate My Sitemap <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 p-4"><i class="bi bi-grid feature-icon"></i>
                        <h3 class="h4 mt-3">Explore All Business Tools</h3>
                        <p>Discover practical tools designed to help your business identify problems and opportunities.</p>
                        <a aria-label="View All Business Tools" class="mbtn mt-auto" href="https://skaleup.it.com/business-tools/">View All Tools <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {include file="inc/business-tools/inc/explore-more-tools.tpl"}

    <section class="hero py-5">
        <div class="container text-center" data-aos="fade-up">
            <h2 class="fw-bold text-light">Your website should work as hard as you do.</h2>
            <p>Get practical help resolving website problems without an unnecessary redesign.</p>
            <a aria-label="Explore Website Rescue" class="mbtn btn btn-light btn-lg" href="https://skaleup.it.com/website-rescue">Explore Website Rescue</a>
        </div>
    </section>
</main>

{include file="inc/layout/footer.tpl"}
