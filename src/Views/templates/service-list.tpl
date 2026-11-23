{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/service-list.min.css" data-ajax-managed-stylesheet="true">

<!-- HERO -->
<section class="solutions-hero">
    <div class="container">
        <div class="row">
            <div class="col-xl-10">
                <div class="section-eyebrow text-success" data-aos="fade-up">Solutions</div>

                <h1 data-aos="fade-up" data-aos-delay="75" class="text-white">
                    Start with the problem.<br class="d-none d-lg-block" />
                    Find the right solution.
                </h1>

                <p class="lead-copy mt-4" data-aos="fade-up" data-aos-delay="150">
                    You don't need to know whether you need a website, automation, CRM help, custom software, marketing, or better reporting. Tell Skale what's getting in the way and we'll help identify the most practical place to start.
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4" data-aos="fade-up" data-aos-delay="225">
                    <span class="hero-pill">Websites that don't convert</span>
                    <span class="hero-pill">Repetitive manual work</span>
                    <span class="hero-pill">Disconnected systems</span>
                    <span class="hero-pill">Software that no longer fits</span>
                    <span class="hero-pill">Marketing that's hard to measure</span>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-5" data-aos="fade-up" data-aos-delay="300">
                    <a onclick="scrollToEl('#solutions')" class="btn-skale"> Explore Solutions </a>
                    <a href="/contact" class="mbtn btn-skale-outline" aria-label="service list hero"> Tell Me What's Not Working </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROBLEM RECOGNITION -->
<section class="section-space">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="section-eyebrow" data-aos="fade-up"> Start With What You Recognize </span>

                <h2 class="section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    What is getting in the way right now?
                </h2>

                <p class="section-copy mt-3 mb-0" data-aos="fade-up" data-aos-delay="125">
                    Most businesses don't experience problems as neat service categories. They experience missed leads, wasted time, unreliable processes, disconnected information, and systems that have become difficult to manage.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-xl-3" data-aos="fade-up">
                <div class="problem-card">
                    <div class="problem-number">01 / CONVERSION</div>
                    <h3>You're getting traffic, but not enough leads.</h3>
                    <p>Visitors reach your website but too few contact you, request information, or take the next step.</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="75">
                <div class="problem-card">
                    <div class="problem-number">02 / EFFICIENCY</div>
                    <h3>Your team keeps doing work manually.</h3>
                    <p>Employees copy data, update spreadsheets, send routine follow-up, create reports, and repeat the same processes.</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="150">
                <div class="problem-card">
                    <div class="problem-number">03 / SYSTEMS</div>
                    <h3>Your technology doesn't work together.</h3>
                    <p>Websites, CRM, marketing tools, software, and data live in separate places and depend on manual handoffs.</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="225">
                <div class="problem-card">
                    <div class="problem-number">04 / SCALE</div>
                    <h3>The systems that used to work are becoming bottlenecks.</h3>
                    <p>Growth is exposing problems with tools, workflows, reporting, customer experiences, or internal processes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORY GRID -->
<section id="solutions" class="section-space bg-light">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="section-eyebrow" data-aos="fade-up"> Four Solution Areas </span>

                <h2 class="section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    Practical help across the systems behind your business.
                </h2>

                <p class="section-copy mt-3 mb-0" data-aos="fade-up" data-aos-delay="125">
                    Each category solves a different kind of business friction. Start with the one that sounds closest to your problem. If several overlap, that's normal.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Websites -->
            <div class="col-lg-6" data-aos="fade-up">
                <article class="category-card">
                    <div class="category-card-top">
                        <div class="category-number">01</div>

                        <span class="section-eyebrow">Websites & Conversion</span>

                        <h2>Make your website a better part of your business.</h2>

                        <p class="category-copy">
                            Improve how your website explains what you do, earns trust, performs across devices, and turns visitors into real opportunities.
                        </p>
                    </div>

                    <ul class="service-list">
                        <li>
                            <a class="mbtn" aria-label="service list Website Design & Development" href="/solutions/website-design-and-development">
                                <span>Website Design & Development</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list WordPress Development" href="/solutions/wordpress-development">
                                <span>WordPress Development</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Conversion Optimization" href="/solutions/conversion-optimization">
                                <span>Conversion Optimization</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Website Rescue" href="/website-rescue">
                                <span>Website Rescue</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>
                    </ul>

                    <div class="category-footer">
                        <a class="mbtn" aria-label="service list Explore Websites & Conversion" href="/solutions/websites-and-conversion"> Explore Websites & Conversion &rarr; </a>
                    </div>
                </article>
            </div>

            <!-- Automation -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="75">
                <article class="category-card">
                    <div class="category-card-top">
                        <div class="category-number">02</div>
                        <span class="section-eyebrow">Automation, CRM & Integrations</span>
                        <h2>Reduce manual work and make your systems work together.</h2>
                        <p class="category-copy">
                            Automate repetitive processes, improve CRM workflows, connect platforms, and make information move reliably between the systems your team depends on.
                        </p>
                    </div>

                    <ul class="service-list">
                        <li>
                            <a class="mbtn" aria-label="service list Workflow Automation" href="/solutions/workflow-automation">
                                <span>Workflow Automation</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list System Integrations" href="/solutions/system-integrations">
                                <span>System Integrations</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list CRM Solutions" href="/solutions/crm-solutions">
                                <span>CRM Solutions</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Marketing Automation" href="/solutions/marketing-automation">
                                <span>Marketing Automation</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>
                    </ul>

                    <div class="category-footer">
                        <a class="mbtn" aria-label="service list Explore Automation, CRM & Integrations" href="/solutions/automation-crm-and-integrations">
                            Explore Automation, CRM & Integrations &rarr;
                        </a>
                    </div>
                </article>
            </div>

            <!-- Software -->
            <div class="col-lg-6" data-aos="fade-up">
                <article class="category-card">
                    <div class="category-card-top">
                        <div class="category-number">03</div>
                        <span class="section-eyebrow">Software & Business Systems</span>
                        <h2>Build better tools for the way your business actually works.</h2>
                        <p class="category-copy">
                            Replace fragile spreadsheets, work around software limitations, and build or improve technology around your workflows, employees, customers, and data.
                        </p>
                    </div>

                    <ul class="service-list">
                        <li>
                            <a class="mbtn" aria-label="service list Custom Software Development" href="/solutions/custom-software-development">
                                <span>Custom Software Development</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Internal Business Tools" href="/solutions/internal-business-tools">
                                <span>Internal Business Tools</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list IT & Technology Solutions" href="/solutions/it-and-technology-solutions">
                                <span>IT & Technology Solutions</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>
                    </ul>

                    <div class="category-footer">
                        <a class="mbtn" aria-label="service list Explore Software & Business Systems" href="/solutions/software-and-business-systems"> Explore Software & Business Systems &rarr; </a>
                    </div>
                </article>
            </div>

            <!-- Marketing -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="75">
                <article class="category-card">
                    <div class="category-card-top">
                        <div class="category-number">04</div>

                        <span class="section-eyebrow">Marketing, Analytics & Growth</span>

                        <h2>Generate opportunities and understand what is actually working.</h2>

                        <p class="category-copy">
                            Attract more qualified visitors, improve paid and organic performance, nurture leads, and build reporting that connects activity to meaningful business outcomes.
                        </p>
                    </div>

                    <ul class="service-list">
                        <li>
                            <a class="mbtn" aria-label="service list SEO" href="/solutions/search-engine-optimization">
                                <span>SEO</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list PPC / Paid Advertising" href="/solutions/ppc-paid-advertising">
                                <span>PPC / Paid Advertising</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Email Marketing" href="/solutions/email-marketing">
                                <span>Email Marketing</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Analytics & Reporting" href="/solutions/analytics-and-reporting">
                                <span>Analytics & Reporting</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>

                        <li>
                            <a class="mbtn" aria-label="service list Strategy & Optimization" href="/solutions/strategy-and-optimization">
                                <span>Strategy & Optimization</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </li>
                    </ul>

                    <div class="category-footer">
                        <a class="mbtn" aria-label="service list Explore Marketing, Analytics & Growth" href="/solutions/marketing-analytics-and-growth">
                            Explore Marketing, Analytics & Growth &rarr;
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- HELP ME CHOOSE -->
<section class="section-space decision-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="section-eyebrow" data-aos="fade-up"> Not Sure Where To Start? </span>

                <h2 class="section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    Choose the problem, not the technology.
                </h2>

                <p class="section-copy mt-3" data-aos="fade-up" data-aos-delay="125">
                    A website problem may actually involve messaging, CRM, tracking, or follow-up. A workflow problem may involve software, automation, and integrations together.
                </p>

                <p class="section-copy" data-aos="fade-up" data-aos-delay="175">
                    You don't need to diagnose that before reaching out.
                </p>

                <a href="/contact" class="mbtn btn-skale mt-2" aria-label="service list Contact" data-aos="fade-up" data-aos-delay="225">
                    Tell Me What's Not Working
                </a>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="decision-row row">
                    <div class="col-md-6 decision-problem">“We're getting traffic but not enough leads.”</div>

                    <div class="col-md-6 decision-solution">
                        Start with
                        <a class="mbtn" aria-label="service list Websites & Conversion" href="/solutions/websites-and-conversion"> Websites & Conversion </a>
                    </div>
                </div>

                <div class="decision-row row">
                    <div class="col-md-6 decision-problem">“Employees keep repeating the same work.”</div>

                    <div class="col-md-6 decision-solution">
                        Start with
                        <a class="mbtn" aria-label="service list Automation, CRM & Integrations" href="/solutions/automation-crm-and-integrations"> Automation, CRM & Integrations </a>
                    </div>
                </div>

                <div class="decision-row row">
                    <div class="col-md-6 decision-problem">
                        “Spreadsheets and existing software aren't enough anymore.”
                    </div>

                    <div class="col-md-6 decision-solution">
                        Start with
                        <a class="mbtn" aria-label="service list Software & Business Systems" href="/solutions/software-and-business-systems"> Software & Business Systems </a>
                    </div>
                </div>

                <div class="decision-row row">
                    <div class="col-md-6 decision-problem">
                        “We're spending money on marketing but don't know what's working.”
                    </div>

                    <div class="col-md-6 decision-solution">
                        Start with
                        <a class="mbtn" aria-label="service list Marketing, Analytics & Growth" href="/solutions/marketing-analytics-and-growth"> Marketing, Analytics & Growth </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONNECTED SYSTEM -->
<section class="section-space system-section">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <span class="section-eyebrow text-success" data-aos="fade-up"> The Skale Approach </span>

                <h2 class="text-white section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    The problem may start in one place and end somewhere else.
                </h2>

                <p class="section-copy mt-3" data-aos="fade-up" data-aos-delay="125">
                    Better results often come from understanding how the full journey works together instead of improving one disconnected piece.
                </p>
            </div>
        </div>

        <div class="row g-3 justify-content-center">
            <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up">
                <div class="system-step">Marketing</div>
            </div>

            <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up" data-aos-delay="50">
                <div class="system-step">Website</div>
            </div>

            <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up" data-aos-delay="100">
                <div class="system-step">CRM</div>
            </div>

            <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up" data-aos-delay="150">
                <div class="system-step">Automation</div>
            </div>

            <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up" data-aos-delay="200">
                <div class="system-step">Reporting</div>
            </div>

            <div class="col-6 col-md-4 col-xl-2" data-aos="fade-up" data-aos-delay="250">
                <div class="system-step">Growth</div>
            </div>
        </div>
    </div>
</section>

<!-- PROOF -->
<section class="section-space">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="section-eyebrow" data-aos="fade-up"> Experience Behind The Work </span>

                <h2 class="section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    Skale is new. The experience behind it isn't.
                </h2>

                <p class="section-copy mt-3 mb-0" data-aos="fade-up" data-aos-delay="125">
                    Founder Joe Brown brings more than two decades of experience across software engineering, websites, automation, data, integrations, product development, and business technology.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="proof-stat">
                    <div class="stat">Weeks &rarr; Hours</div>
                    <h3>Automated customer onboarding</h3>
                    <p>Replaced a heavily manual onboarding process with an automated data workflow that dramatically reduced processing time.</p>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="75">
                <div class="proof-stat">
                    <div class="stat">70K &rarr; 1M+</div>
                    <h3>Scaled a complex data platform</h3>
                    <p>Helped modernize systems supporting growth from roughly 70,000 product records to more than one million.</p>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                <div class="proof-stat">
                    <div class="stat">~40%</div>
                    <h3>Improved application performance</h3>
                    <p>Identified performance bottlenecks and improved application efficiency through engineering and system optimization.</p>
                </div>
            </div>
        </div>

        <p class="small text-secondary mt-4 mb-0" data-aos="fade-up">
            Selected results reflect professional and consulting work completed by Skale founder Joe Brown prior to founding Skale.
        </p>
    </div>
</section>

<!-- WHO IT IS FOR -->
<section class="section-space bg-light">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <span class="section-eyebrow" data-aos="fade-up"> Who Skale Is For </span>

                <h2 class="section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    A strong fit when growth starts creating friction.
                </h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-xl-3" data-aos="fade-up">
                <div class="fit-card">
                    <h3>Growing businesses</h3>
                    <p>You have customers and momentum, but the technology behind the business hasn't kept pace.</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="75">
                <div class="fit-card">
                    <h3>Teams buried in manual work</h3>
                    <p>Repetitive tasks, spreadsheets, and handoffs consume more time than they should.</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="150">
                <div class="fit-card">
                    <h3>Disconnected systems</h3>
                    <p>Your website, CRM, marketing, operations, or reporting tools don't reliably work together.</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="225">
                <div class="fit-card">
                    <h3>Unclear technology problems</h3>
                    <p>You know something is limiting the business but haven't determined what should change yet.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section-space">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <span class="section-eyebrow" data-aos="fade-up"> How It Works </span>

                <h2 class="section-title display-5" data-aos="fade-up" data-aos-delay="75">
                    Start with the business problem. Technology comes second.
                </h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="problem-card">
                    <div class="problem-number">01</div>
                    <h3>Find the friction</h3>
                    <p>Understand what is happening today, where time or opportunities are being lost, and what is creating the problem.</p>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="75">
                <div class="problem-card">
                    <div class="problem-number">02</div>
                    <h3>Identify the highest-impact fix</h3>
                    <p>Determine what will make the biggest practical difference before adding software, redesigning anything, or changing platforms.</p>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
                <div class="problem-card">
                    <div class="problem-number">03</div>
                    <h3>Build, connect, and improve</h3>
                    <p>Implement the solution, measure the result, and continue improving the system as the business changes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="section-space final-cta rounded-0">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="section-eyebrow text-success" data-aos="fade-up"> A Better First Step </span>

                <h2 class="section-title display-4" data-aos="fade-up" data-aos-delay="75">
                    Tell me what's not working.
                </h2>

                <p class="section-copy mt-3" data-aos="fade-up" data-aos-delay="125">
                    You don't need a project plan, technical specification, or even a clear idea of which service you need.
                </p>

                <p class="section-copy" data-aos="fade-up" data-aos-delay="175">
                    Send a short description of the problem. I'll review what you've shared and recommend the most practical next step.
                </p>

                <a href="/contact" class="btn-skale mt-2 mbtn" aria-label="service list Contact" data-aos="fade-up" data-aos-delay="225">
                    Tell Me What's Not Working
                </a>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="cta-panel">
                    <h3 class="fw-bold text-white">Start with the problem.</h3>

                    <p class="text-white-50">A few sentences are enough.</p>

                    <ul class="check-list">
                        <li>
                            <span class="check">✓</span>
                            <span>No obligation to schedule a call</span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>No generic service package</span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>You don't need to diagnose the solution</span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>Direct response from Skale's founder</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{include file="inc/layout/footer.tpl"}
