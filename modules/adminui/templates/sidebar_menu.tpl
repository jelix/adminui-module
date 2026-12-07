


{assign $badgeclass=array(
'primary'=>'text-bg-primary',
'secondary'=>'text-bg-secondary',
'success'=>'text-bg-success',
'danger'=>'text-bg-danger',
'warning'=>'text-bg-warning',
'info'=>'text-bg-info',)}

<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav sidebar-menu flex-column {$sidebar->navCssClass()}"
        data-lte-toggle="treeview" role="menu" data-accordion="false"
        id="navigation">

    {foreach $sidebar->getMenuItems() as $item}
        {if $item->getType() == 'submenu' && $item->hasChildren()}
            <li class="nav-header">{$item->getLabel()}</li>
            {fetchtpl 'adminui~sidebar_submenu', array('menuitems'=>$item->getChildren()) }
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
    </ul>
</nav>
<!-- /.sidebar-menu -->
