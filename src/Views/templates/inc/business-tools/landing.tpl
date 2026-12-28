{include file="inc/layout/header.tpl"}

<link rel="stylesheet" href="{$smarty.ENV.WEB_ROOT}css/business-tools.min.css" data-ajax-managed-stylesheet="true">


<main>
    <section class="hero py-4">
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

    {include file="inc/business-tools/inc/explore-more-tools.tpl"}

    <section class="section-pad">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="eyebrow text-primary">Discover hidden issues</div>
                    <h2 class="fw-bold">Technology problems aren't always obvious.</h2>
                </div>

                <div class="col-lg-7" data-aos="fade-up">
                    <p>We built these free tools to help businesses uncover issues, identify opportunities and make better-informed decisions about their technology. Whether you fix the problems yourself or need a little help, understanding them is the first step.</p>
                    <a href="{$smarty.ENV.SITE_URL}business-tools/automation-roi-calculator"  aria-label="Automation ROI Calculator" class="mbtn btn btn-outline-primary">Calculate Your Potential Savings</a>
                </div>
            </div>
        </div>
    </section>
</main>

{include file="inc/layout/footer.tpl"}
