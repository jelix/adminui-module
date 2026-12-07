<div class="float-end d-none d-sm-inline-block">
    <a href="https://adminlte.io">AdminLTE</a> Theme
</div>
{if $appHtmlCopyright}
    <div class="float-start d-none d-sm-inline-block">
        {$appHtmlCopyright}
    </div>
{/if}
{if $appVersion}
    <div class="d-none d-sm-inline-block">
        <b>Version</b> {$appVersion|eschtml}
    </div>
{/if}
