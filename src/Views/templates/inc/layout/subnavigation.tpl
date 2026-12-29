{if !empty($subnavigation)}
    <div class="bg-white">
        <nav class="d-flex justify-content-center nav tool-nav gap-2 py-2" aria-label="Section navigation">
            {foreach $subnavigation as $item}
                <a aria-label="Subnav {$item.title}" class="mbtn nav-link{if $item.isCurrent || $item.isActive} active{/if}"{if $item.isCurrent} aria-current="page"{/if} href="{$item.url|escape:'html'}">
                    {if $item.icon}<i class="bi bi-{$item.icon|escape:'html'} me-2" aria-hidden="true"></i>{/if}
                    {$item.title|escape:'html'}
                </a>
            {/foreach}
        </nav>

        {foreach $subnavigation as $item}
            {if $item.isActive && !empty($item.children)}
                <nav class="d-flex justify-content-center nav tool-nav gap-2 py-2 third-nav" aria-label="{$item.title|escape:'html'} navigation">
                    {foreach $item.children as $child}
                        <a aria-label="Subnav {$child.title}" class="mbtn nav-link{if $child.isCurrent} active{/if}"{if $child.isCurrent} aria-current="page"{/if} href="{$child.url|escape:'html'}">
                            {if $child.icon}<i class="bi bi-{$child.icon|escape:'html'} me-2" aria-hidden="true"></i>{/if}
                            {$child.title|escape:'html'}
                        </a>
                    {/foreach}
                </nav>
            {/if}
        {/foreach}
    </div>
{/if}
