</div>
<!-- end of page-content -->

{if (isset($footer) && $footer === 'false')}

{else}
    <footer class="footer-landing py-4 bg-dark-custom border-top border-secondary">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <a href="https://skaleup.it.com/" class="mbtn brand text-white" aria-label="footer logo link">
                    skale<span class="brand-dot">.</span>
                </a>

                <div class="small text-white-50">&copy; {$smarty.now|date_format:"%Y"} {$smarty.ENV.SITE_NAME}. All rights reserved.</div>
            </div>
        </div>
    </footer>

    <footer class="footer-main section-space-sm">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4">
                    <a aria-label="footer brand logo link" class="mbtn footer-brand text-decoration-none" href="/">{$smarty.ENV.SITE_NAME_LOGO}<span class="brand-dot">.</span></a>
                    <p class="mt-3 mb-4">Strategy, technology, and marketing systems built to help businesses work smarter and grow with confidence.</p>
                    <a aria-label="footer contact button" class="mbtn btn btn-outline-light" href="{$smarty.ENV.SITE_URL}{$smarty.ENV.URL_CONTACT}">Start a Conversation</a>
                </div>

                <div class="col-6 col-lg-3 ms-lg-auto">
                    <h2 class="h6 text-white">Solutions</h2>
                    <ul class="list-unstyled mb-0">
                        {foreach from=$serviceList key=key item=service}
                            <li class="mb-2">
                                <a class="mbtn {if isset($serviceMenu) && $serviceMenu->url == $service->url}active{/if}" aria-label="footer solutions {$service->title}" href="{$smarty.ENV.SITE_URL}{$service->url|regex_replace:'~^/+~':''}">{$service->title}</a>
                            </li>
                        {/foreach}
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h2 class="h6 text-white">Company</h2>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{$smarty.ENV.SITE_URL}about" class="mbtn" aria-label="footer about">About</a>
                        </li>

                        <li class="mb-2">
                            <a href="{$smarty.ENV.SITE_URL}blog" class="mbtn" aria-label="footer blog">Insights</a>
                        </li>

                        <li class="mb-2">
                            <a href="{$smarty.ENV.SITE_URL}business-tools" class="mbtn" aria-label="footer business tools">Free Tools</a>
                        </li>

                        <li class="mb-2">
                            <a href="{$smarty.ENV.SITE_URL}{$smarty.ENV.URL_CONTACT}" class="mbtn" aria-label="footer contact">Contact</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h2 class="h6 text-white">Contact</h2>
                    {if isset($smarty.ENV.SITE_PHONE) && $smarty.ENV.SITE_PHONE != ''}
                        <p class="mb-2">{include file="inc/buttons/phone-link.tpl" type="link"}</p>
                    {/if}

                    <p class="mb-2">{include file="inc/buttons/email-link.tpl" type="link"}</p>

                    <p class="mb-2">
                        <a aria-label="{$smarty.ENV.SITE_URL_DISPLAY} on Facebook" target="_blank" href="{$smarty.ENV.FACEBOOK_PAGE_URL}" class="me-4 text-reset"><i class="fab fa-facebook-f"></i></a>
                        <a aria-label="{$smarty.ENV.SITE_URL_DISPLAY} on LinkedIn" target="_blank" target="_blank" href="{$smarty.ENV.LINKEDIN_PAGE_URL}" class="me-4 text-reset"><i class="fab fa-linkedin"></i></a>
                    </p>

                    <p class="small mb-0">Serving growing businesses in New Jersey and across the United States.</p>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small">
                <span>&copy; {$smarty.now|date_format:"Y"} <a class="text-reset fw-bold mbtn" aria-label="footer copyright" href="{$smarty.ENV.SITE_URL}">{$smarty.ENV.SITE_NAME}</a>. All rights reserved.</span>
                <span>
                    {foreach from=$footerNav item=item key=key name=name}
                        <a aria-label="footer nav {$item.title}" href="{$smarty.ENV.SITE_URL}{$item.url|regex_replace:'~^/+~':''}" class="mbtn {if $p1 == $item.url}active{/if}">
                            {$item.title}
                        </a>
                        {if !$smarty.foreach.name.last}
                            &nbsp;
                        {/if}
                    {/foreach}
                </span>
            </div>
        </div>
    </footer>

    <!-- Mobile sticky CTA -->
    <div class="d-lg-none sticky-mobile-cta">
        <a aria-label="footer mobile contact button" class="mbtn btn btn-skale w-100" href="{$smarty.ENV.SITE_URL}{$smarty.ENV.URL_CONTACT}">Tell Me What's Not Working</a>
    </div>

    <!-- Back to top button -->
    <button type="button" class="btn btn-danger btn-floating btn-lg" id="btn-back-to-top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    {include file="inc/layout/hidden-links.tpl"}

    {include file="inc/layout/scripts.tpl"}

</body>
</html>
{/if}
