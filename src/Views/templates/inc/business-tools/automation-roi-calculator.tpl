{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/business-tools.min.css" data-ajax-managed-stylesheet="true">


<main>
    <section class="hero py-5">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8" data-aos="fade-up">
                    <p class="eyebrow text-info mb-3">Free business tools / Automation</p>
                    <h1 class="text-light display-5 fw-bold">How much is manual work costing your business?</h1>
                    <p class="text-white lead mb-3">Use our free Business Automation ROI Calculator to estimate how much time and money you could recover by automating repetitive tasks.</p>
                    <div class="d-flex flex-wrap gap-3 small"><span><i class="bi bi-check-circle me-1"></i>Free to use</span><span><i class="bi bi-check-circle me-1"></i>No account required</span><span><i class="bi bi-check-circle me-1"></i>Instant results</span></div>
                </div>
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="border border-light border-opacity-25 rounded-4 p-4"><i class="bi bi-clock-history fs-1 text-info"></i>
                        <h2 class="h5 mt-3">More time for meaningful work.</h2>
                        <p class="mb-0 text-light">Before hiring another employee or buying more software, find out how much of your existing workload could be eliminated.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="calculator" class="section-pad soft">
        <div class="container">
            <div class="mb-4" data-aos="fade-up">
                <h2 class="fw-bold">Calculate your automation opportunity</h2>
                <p class="text-muted mb-0">Adjust the assumptions below to see how automation could impact your business. Start with one repetitive workflow.</p>
            </div>
            <div class="row g-4 align-items-start">
                <div class="col-lg-6">
                    <form id="roiForm" class="panel" data-aos="fade-up">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="h5 mb-0">Your business inputs</h3><button type="reset" class="btn btn-sm btn-outline-secondary no-print"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                        </div>
                        <div class="mb-3"><label class="form-label" for="workflow">What would you like to automate?</label><select class="form-select" id="workflow">
                                <option value="">Select a workflow (optional)</option>
                                <option>Data entry and synchronization</option>
                                <option>Customer onboarding</option>
                                <option>Reporting and analytics</option>
                                <option>Order processing</option>
                                <option>Lead management and follow-ups</option>
                                <option>Invoicing and administration</option>
                                <option>Other repetitive work</option>
                        </select></div>
                        <div class="row g-3" id="inputs">
                            <div class="col-sm-6"><label class="form-label" for="staff">Employees involved</label><input class="form-control calc-input" type="number" id="staff" value="5" min="1" max="100000" step="1" required aria-describedby="staffHelp">
                                <div class="form-text" id="staffHelp">People performing this workflow.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="hours">Hours per employee / week</label><input class="form-control calc-input" type="number" id="hours" value="5" min="0" max="168" step="0.25" required aria-describedby="hoursHelp">
                                <div class="form-text" id="hoursHelp">Time spent on this workflow only.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="rate">Total hourly employee cost ($)</label><input class="form-control calc-input" type="number" id="rate" value="35" min="0" max="10000" step="0.01" required aria-describedby="rateHelp">
                                <div class="form-text" id="rateHelp">Include wages, benefits and overhead where known.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="weeks">Working weeks / year</label><input class="form-control calc-input" type="number" id="weeks" value="50" min="1" max="52" step="1" required aria-describedby="weeksHelp">
                                <div class="form-text" id="weeksHelp">Account for holidays and time off.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="percent">Work that could be automated (%)</label><input class="form-control calc-input" type="number" id="percent" value="60" min="0" max="100" step="1" required aria-describedby="percentHelp">
                                <div class="form-text" id="percentHelp">Use a conservative estimate.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="realization">Percentage of saved time put to productive use (%)</label><input class="form-control calc-input" type="number" id="realization" value="70" min="0" max="100" step="1" required aria-describedby="realizationHelp">
                                <div class="form-text" id="realizationHelp">Share of recovered time that creates usable business value.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="setup">One-time implementation cost ($)</label><input class="form-control calc-input" type="number" id="setup" value="3000" min="0" max="100000000" step="0.01" required aria-describedby="setupHelp">
                                <div class="form-text" id="setupHelp">Development, setup and training.</div>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="monthly">Ongoing monthly cost ($)</label><input class="form-control calc-input" type="number" id="monthly" value="100" min="0" max="10000000" step="0.01" required aria-describedby="monthlyHelp">
                                <div class="form-text" id="monthlyHelp">Software, hosting and maintenance.</div>
                            </div>
                        </div>
                        <div class="alert alert-light border mt-4 mb-0 small"><i class="bi bi-info-circle me-1"></i>These are planning estimates, not guaranteed savings. No information is submitted when you use this calculator.</div>
                    </form>
                </div>
                <div class="col-lg-6">
                    <section id="roiPrintReport" class="panel result-panel" data-aos="fade-up" aria-labelledby="resultsTitle">
                        <div class="print-report-header" aria-hidden="true">
                            <div class="print-brand">skale<span>.</span></div>
                            <div class="print-report-meta">
                                <strong>Automation ROI Calculator</strong>
                                <span id="printReportDate"></span>
                            </div>
                        </div>
                        <p class="eyebrow text-primary mb-2">Your estimated opportunity</p>
                        <h3 id="resultsTitle" class="h4 fw-bold">Automation results</h3>
                        <div id="invalid" class="alert alert-warning d-none" role="alert">Enter valid values within the indicated ranges to calculate results.</div>
                        <div id="results" aria-live="polite" aria-atomic="true">
                            <div class="row g-3 my-2">
                                <div class="col-6">
                                    <div class="metric"><small>Annual hours recovered</small><strong id="savedHours">—</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="metric"><small>Estimated annual value of time</small><strong id="annualValue">—</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="metric"><small>First-year net value</small><strong id="net">—</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="metric"><small>First-year ROI</small><strong id="roi">—</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="metric"><small>Estimated payback</small><strong id="payback">—</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="metric"><small>Monthly hours recovered</small><strong id="monthlyHours">—</strong></div>
                                </div>
                            </div>
                            <hr>
                            <h4 class="h6">Annual workflow labor cost</h4>
                            <div class="progress mb-2" role="img" id="costChart" aria-label="Labor cost breakdown">
                                <div id="remainingBar" class="progress-bar bg-secondary"></div>
                                <div id="unrealizedBar" class="progress-bar bg-warning"></div>
                                <div id="valueBar" class="progress-bar bg-success"></div>
                            </div>
                            <div class="small d-flex flex-column gap-1">
                                <div class="d-flex justify-content-between"><span><i class="bi bi-square-fill text-secondary me-2"></i>Remaining manual labor</span><strong id="remaining">—</strong></div>
                                <div class="d-flex justify-content-between"><span><i class="bi bi-square-fill text-warning me-2"></i>Recovered value not realized</span><strong id="unrealized">—</strong></div>
                                <div class="d-flex justify-content-between"><span><i class="bi bi-square-fill text-success me-2"></i>Realized labor value</span><strong id="realized">—</strong></div>
                            </div>
                            <hr>
                            <div class="small d-flex justify-content-between"><span>First-year implementation + running costs</span><strong id="totalCost">—</strong></div>
                            <p id="insight" class="mt-3 mb-0 small text-muted"></p>
                            <p class="mt-3 mb-0 small text-muted">Recovered time represents potential productive capacity. It does not necessarily represent a direct reduction in payroll expenses.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-4 no-print"><button id="download" class="btn btn-outline-primary" type="button"><i class="bi bi-download me-1"></i>Download CSV</button><button id="print" class="btn btn-outline-secondary" type="button"><i class="bi bi-printer me-1"></i>Print / Save PDF</button></div>
                    </section>
                </div>
            </div>
            <div class="panel mt-4 no-print" data-aos="fade-up">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <p class="eyebrow text-primary">Turn estimates into a plan</p>
                        <h2 class="h3 fw-bold">What could your business actually automate?</h2>
                        <p class="mb-0 text-muted">Skale can help you identify the right workflows, connect your existing software and determine whether automation is worth the investment. Request a free automation opportunity assessment.</p>
                    </div>
                    <div class="col-lg-4">
                        <a aria-label="Request My Free Assessment" id="roiAssessmentLink" class="mbtn btn btn-primary btn-lg w-100" href="/contact">Request My Free Assessment <i class="bi bi-arrow-right"></i></a>
                        <a aria-label="Explore workflow optimization" class="mbtn d-block text-center mt-2" href="/task-management">Explore workflow optimization</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-pad" aria-labelledby="roiCaseStudyTitle">
        <div class="container" data-aos="fade-up">
            <div class="roi-case-study panel">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-7">
                        <p class="eyebrow text-primary mb-3">Real-world automation experience</p>
                        <h2 id="roiCaseStudyTitle" class="display-6 fw-bold mb-3">How we reduced customer onboarding from a week to hours.</h2>
                        <p class="lead text-muted mb-4">A real example of replacing repetitive manual processing with an automated workflow.</p>
                        <a class="btn btn-primary" href="https://skaleup.it.com/our-work/case-study-foodfacts">
                            Read the customer onboarding case study <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="roi-case-metric">
                                    <span>Before</span>
                                    <strong>1 week</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="roi-case-metric roi-case-metric-after">
                                    <span>After</span>
                                    <strong>Hours</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="education" class="section-pad">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7" data-aos="fade-up">
                    <h2 class="fw-bold">What is business automation ROI?</h2>
                    <p>Automation ROI compares the estimated value created by automating a process with the cost of implementing and maintaining it. It helps you decide which improvements are worth pursuing before committing to a project.</p>
                    <h3 class="h5 mt-4">How we calculate your results</h3>
                    <ul class="lh-lg">
                        <li>Annual hours recovered = employees × weekly hours × working weeks × automation percentage.</li>
                        <li>Realized annual value = recovered hours × hourly labor cost × realization percentage.</li>
                        <li>First-year net value = realized annual value − implementation cost − 12 months of ongoing costs.</li>
                        <li>First-year ROI = first-year net value ÷ first-year costs × 100.</li>
                        <li>Payback = implementation cost ÷ positive monthly net value.</li>
                    </ul>
                    <p class="small text-muted">The model assumes benefits begin immediately and remain consistent. It excludes taxes, financing, ramp-up time and unquantified benefits. Recovered time is not necessarily a reduction in payroll or cash expenses.</p>
                </div>
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="panel soft">
                        <h3 class="h5">Where to look for automation opportunities</h3>
                        <div class="d-grid gap-3 mt-3">
                            <div><i class="bi bi-arrow-repeat text-primary me-2"></i><strong>Data entry:</strong> eliminate duplicate entry across systems.</div>
                            <div><i class="bi bi-person-check text-primary me-2"></i><strong>Onboarding:</strong> automate routine customer setup.</div>
                            <div><i class="bi bi-bar-chart text-primary me-2"></i><strong>Reporting:</strong> generate and distribute recurring reports.</div>
                            <div><i class="bi bi-envelope-check text-primary me-2"></i><strong>Lead management:</strong> route inquiries and trigger follow-ups.</div>
                            <div><i class="bi bi-box-seam text-primary me-2"></i><strong>Order processing:</strong> synchronize orders and status updates.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-pad soft">
        <div class="container" data-aos="fade-up">
            <h2 class="fw-bold mb-4">Frequently asked questions</h2>
            <div class="accordion" id="faq">
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq0" aria-expanded="false" aria-controls="faq0">Is this calculator free?</button></h3>
                    <div id="faq0" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Yes. You can calculate, adjust and download your results without an account or email address.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">Does recovered time mean actual cash savings?</button></h3>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Not necessarily. Recovered time may allow employees to serve more customers or complete higher-value work. Cash savings require an actual reduction in expenses.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">What is a good automation ROI?</button></h3>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">There is no universal target. Consider implementation risk, payback, ongoing costs and the value of the time recovered.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">What if I do not know the implementation cost?</button></h3>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Use a rough estimate and test several scenarios. A scoped assessment can help establish a more realistic cost.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">Can small businesses benefit from automation?</button></h3>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Yes. Even a single recurring task can be a candidate if the process is stable and the benefits outweigh the costs.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">Can Skale help implement automation?</button></h3>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">Skale offers workflow automation, systems integration and custom software services. Request an assessment to discuss your specific process.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {include file="inc/business-tools/inc/explore-more-tools.tpl"}
</main>

{include file="inc/layout/footer.tpl"}
