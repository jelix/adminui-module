{if $isAuthenticated}
<li class="nav-item  dropdown user user-menu">
    <a href="#" class="nav-link" data-bs-toggle="dropdown" aria-expanded="false">
        {if $photoUrl}<img src="{$photoUrl}" class="user-image rounded-circle shadow" alt="{$username|eschtml}">
        {else}
            <i class="bi bi-person"></i>
        {/if}
        <span class="d-none d-sm-inline">{$username|eschtml}</span>
    </a>
    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
        <div class="dropdown-item user-header">
            {if $photoUrl}<img src="{$photoUrl}" class="rounded-circle" alt="{$username|eschtml}">{/if}
            <p>
                {$username|eschtml}
            </p>
        </div>
        <div class="dropdown-divider"></div>

                {foreach $links as $link}
                    <a href="{$link->getUrl()}"  {if $link->toNewWindow()} target="_blank"{/if} class="dropdown-item">
                        {$link->getLabel()}
                    </a>

                {/foreach}
        <div class="dropdown-divider"></div>
        <div class="dropdown-item user-footer">
            <div class="float-start">
                {if $profileLink}<a href="{$profileLink}" class="btn btn-secondary btn-sm">{@adminui~ui.header.account.profile@}</a>{/if}
            </div>
            <div class="float-end">
                {if $signOutLink}<a href="{$signOutLink}" class="btn btn-secondary btn-sm">{@adminui~ui.header.account.signout@}</a>{/if}
            </div>
        </div>
    </div>
</li>
{else}
    <li class="nav-item d-none d-sm-inline-block">
        <a href="{$signInLink}" title="{$label|eschtml}" class="nav-link">
            <i class="bi bi-{$icon}"></i>
            <span class="d-none d-sm-inline">{$label|eschtml}</span>
        </a>
    </li>
{/if}
