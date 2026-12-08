<div class="small-box {$backgroundClass}">
    <div class="inner">
        <h3>{$title}</h3>

        <p>{$information}</p>
    </div>
    <div class="small-box-icon">
        <i class="{$iconClass}"></i>
    </div>
    {if $link}
    <a href="{$link}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
        {@adminui~ui.dashboard.smallbox.moreinfo@}
        <i class="bi bi-link-45deg"></i></a>
    {/if}
</div>
