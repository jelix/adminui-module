{assign $badgeclass=array(
'primary'=>'text-bg-primary',
'secondary'=>'text-bg-secondary',
'success'=>'text-bg-success',
'danger'=>'text-bg-danger',
'warning'=>'text-bg-warning',
'info'=>'text-bg-info',)}

<li class="nav-item dropdown">
    <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false" title="{$label|eschtml}">
        <i class="bi bi-{$icon}"></i> {if $showLabel}<span class="nav-item-label">{$label|eschtml}</span>{/if}
        {foreach $badgePills as $badge}
            <span class="badge navbar-badge {$badgeclass[$badge['type']]}">{$badge['label']|eschtml}</span>
        {/foreach}
    </a>
    <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end">
        {if $header}<span class="dropdown-item dropdown-header">{$header}</span>
        <div class="dropdown-divider"></div>
        {/if}
        {foreach $links as $link}
            {if is_string($link)}
               {$link}
            {elseif get_class($link) == "Jelix\AdminUI\Link"}
            <a href="{$link->getUrl()}"  {if $link->toNewWindow()} target="_blank"{/if} class="dropdown-item">
                {$link->getLabel()}
            </a>
            {elseif get_class($link) == "Jelix\AdminUI\NavBar\MessageItem"}
                <a href="{$link->getUrl()}" {if $link->toNewWindow()}target="_blank"{/if} class="dropdown-item">
                    <div class="d-flex">
                        {if $link->getSenderImage()}
                        <div class="flex-shrink-0">
                            <img src="{$link->getSenderImage()}" class="rounded-circle img-size-50 me-3" alt="{$link->getSenderName()|eschtml}">
                         </div>
                        {/if}
                        <div class="flex-grow-1">
                            <p class="dropdown-item-title">{$link->getSenderName()|eschtml}</p>
                            <p class="fs-7">{$link->getSubject()|eschtml}</p>
                            <p class="fs-7 text-secondary">
                                <i class="bi bi-clock-fill me-1"></i> {$link->getDate()|jdatetime}
                            </p>
                        </div>
                    </div>
                </a>
            {elseif get_class($link) == "Jelix\AdminUI\NavBar\NotificationItem"}
                <a href="{$link->getUrl()}" class="dropdown-item">
                    <i class="bi bi-{$link->getIcon()} me-2"></i>
                    {$link->getLabel()}
                    <span class="float-end text-secondary fs-7">{$link->getDate()|jdatetime}</span>
                </a>
            {else}
                {$link}
            {/if}
            <div class="dropdown-divider"></div>
        {/foreach}

        {$footer}
    </div>
</li>
