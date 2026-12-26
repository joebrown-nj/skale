{if !empty($subnavigation)}
    <div class="bg-white border-bottom">
        <nav class="container nav tool-nav gap-2 py-2" aria-label="Section navigation">
            {foreach $subnavigation as $item}
                <a class="mbtn nav-link{if $item.isCurrent} active{/if}"{if $item.isCurrent} aria-current="page"{/if} href="{$item.url|escape:'html'}">
                    {if $item.icon}<i class="bi bi-{$item.icon|escape:'html'} me-2" aria-hidden="true"></i>{/if}
                    {$item.title|escape:'html'}
                </a>
            {/foreach}
        </nav>
    </div>
{/if}
