<div class="bg-white border-bottom">
    <nav class="container nav tool-nav gap-2 py-2" aria-label="Business tools navigation">
        <a class="mbtn nav-link {if !$p2}active{/if}" aria-current="page" href="/business-tools"><i class="bi bi-grid me-2"></i>All tools</a>
        <a class="mbtn nav-link {if $p2 == 'http-error-checker'}active{/if}" href="/business-tools/http-error-checker"><i class="bi bi-link-45deg me-2"></i>HTTP Error Checker</a>
        <a class="mbtn nav-link {if $p2 == 'xml-sitemap-generator'}active{/if}" href="/business-tools/xml-sitemap-generator"><i class="bi bi-diagram-3 me-2"></i>XML Sitemap Generator</a>
        <a class="mbtn nav-link {if $p2 == 'automation-roi-calculator'}active{/if}" href="/business-tools/automation-roi-calculator"><i class="bi bi-gear me-2"></i>Automation ROI Calculator</a>
    </nav>
</div>
