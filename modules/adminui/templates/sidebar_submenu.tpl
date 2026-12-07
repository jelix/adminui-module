{assign $badgeclass=array(
'primary'=>'text-bg-primary',
'secondary'=>'text-bg-secondary',
'success'=>'text-bg-success',
'danger'=>'text-bg-danger',
'warning'=>'text-bg-warning',
'info'=>'text-bg-info',)}

{foreach $menuitems as $item}
    {if $item->getType() == 'submenu' && $item->hasChildren()}
<li class="nav-item">
    <a href="#" class="nav-link{if $item->isActive()} active{/if}">
        {if $item->getIcon()}<i class="nav-icon bi bi-{$item->getIcon()}"></i>
        {else}<i class="nav-icon bi bi-circle"></i>{/if}
        <p>{$item->getLabel()}
                {foreach $item->getBadgePills() as $badge}
                    <span class="nav-badge badge {$badgeclass[$badge['type']]} me-3">{$badge['label']|eschtml}</span>
                {/foreach}
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        {fetchtpl 'adminui~sidebar_submenu', array('menuitems'=>$item->getChildren()) }
    </ul>
</li>
    {elseif $item->getType() == 'url'}
        <li class="nav-item">
            <a href="{$item->getUrl()}"  class="nav-link{if $item->isActive()} active{/if}">
                {if $item->getIcon()}<i class="nav-icon bi bi-{$item->getIcon()}"></i>
                {else}<i class="nav-icon bi bi-circle"></i>{/if}
                <p>{$item->getLabel()|eschtml}
                    {foreach $item->getBadgePills() as $badge}
                        <span class="nav-badge badge {$badgeclass[$badge['type']]}">{$badge['label']|eschtml}</span>
                    {/foreach}
                </p>
            </a>
        </li>
    {elseif $item->getType() == 'html'}
        <li class="nav-item">{$item->getHtml()}</li>
    {/if}
{/foreach}
