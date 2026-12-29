{if isset($hideBreadcrumb) && $hideBreadcrumb === true}
    {elseif isset($viewName) && ($viewName == 'landing' || $viewName == 'thank-you')}
    {elseif !empty($breadcrumbs)}
    <nav aria-label="Breadcrumb" class="mb-0 bg-white border-bottom">
        <div class="container py-2">
            <ol class="breadcrumb mb-0 small" itemscope itemtype="https://schema.org/BreadcrumbList">
                {foreach $breadcrumbs as $breadcrumb}
                    <li class="breadcrumb-item{if $breadcrumb.isCurrent} active{/if}"{if $breadcrumb.isCurrent} aria-current="page"{/if} itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        {if $breadcrumb.isCurrent}
                            <span itemprop="name">{$breadcrumb.title|escape:'html'}</span>
                        {else}
                            <a class="mbtn" itemprop="item" href="{$breadcrumb.url|escape:'html'}">
                                <span itemprop="name">{$breadcrumb.title|escape:'html'}</span>
                            </a>
                        {/if}
                        <meta itemprop="position" content="{$position + 1}">
                    </li>
                {/foreach}
            </ol>
        </div>
    </nav>
{/if}

