{meta_html assets 'adminlte'}
<div class="app-wrapper">
      <!-- Preloader -->
    {if $showPreloader}
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{$urlAdminLteAssets}dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>
    {/if}

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand {$navbar->cssClass()}">
        <div class="container-fluid">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            {foreach $navbar->getLeftItems() as $items}
                {$items}
            {/foreach}
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ms-auto">
            {foreach $navbar->getItems() as $items}
                {$items}
            {/foreach}
            {if $navbar->showFullScreenMode()}
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="fullscreen" href="#" role="button">
                    <i class="bi bi-arrows-fullscreen"></i>
                </a>
            </li>
            {/if}
            {if $controlSidebar->hasPanels()}
            <li class="nav-item">
                <a class="nav-link" href="#" role="button" data-bs-toggle="offcanvas" data-bs-target="#control-sidebar">
                    <i class="bi bi-grid"></i>
                </a>
            </li>
            {/if}
        </ul>
        </div>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="app-sidebar {$sidebar->cssClass()}"{if $sidebar->dataThemeAttribute()} data-bs-theme="{$sidebar->dataThemeAttribute()}"{/if}>
        <!-- Brand Logo -->
        <div class="sidebar-brand">
            <a href="{$j_basepath}" class="brand-link {$brandClass}">
                {$appHtmlLogoMini}
                <span class="brand-text fw-light">{$appHtmlLogo}</span>
            </a>
        </div>

        {if $sidebar->isSearchFormMenuEnabled()}
            <!-- SidebarSearch Form -->
            <div class="sidebar-search" role="search">
                <label class="visually-hidden" for="sidebar-search-input">{@adminui~ui.menu.searchform.label@}</label>
                <input type="search"
                       id="sidebar-search-input"
                       class="form-control form-control-sm"
                       placeholder="Filter menu…"
                       autocomplete="off"
                       data-lte-toggle="sidebar-search"
                       data-lte-target="#navigation"
                />
                <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
                    {@adminui~ui.menu.searchform.no.results@}
                </p>
            </div>
        {/if}
        <!-- Sidebar -->
        <div class="sidebar-wrapper">
            {include 'adminui~sidebar_menu'}
        </div>
    </aside>

    <main class="app-main">
        <section class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h1>
                            {$page_title|eschtml}

                        </h1>
                        {if $sub_page_title}<small>{$sub_page_title|eschtml}</small>{/if}
                    </div>
                    <div class="col-sm-6">
                        {if $breadcrumb}
                        <ol class="breadcrumb float-sm-end">
                            {foreach $breadcrumb as $item}
                            <li class="breadcrumb-item"><a href="{$item['url']}">{if isset($item['icon-class'])}<i class="{$item['icon-class']}"></i>{/if} {$item['label']}</a></li>
                            {/foreach}
                            <li class="breadcrumb-item active">{$page_title|eschtml}</li>
                        </ol>
                        {/if}
                    </div>
                </div>
            </div>
        </section>

        <section class="app-content">
            <div class="container-fluid">
        {$MAIN}
            </div>
        </section>
    </main>

    <footer class="app-footer text-center {$footer->cssClass()}">
        {$footer}
    </footer>
    {if $controlSidebar->hasPanels()}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="control-sidebar" aria-labelledby="control-sidebar-label">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="control-sidebar-label">&nbsp;</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav nav-tabs nav-justified" role="tablist">
                {foreach $controlSidebar->getPanels() as $k => $panel}
                    <li class="nav-item" role="presentation">
                        <a href="#control-sidebar-{$panel->getId()}-tab" title="{$panel->getLabel()|eschtml}"
                        class="nav-link {if $k==0}active{/if}" data-bs-toggle="pill" role="tab"
                           aria-controls="control-sidebar-{$panel->getId()}-tab" {if $k==0}aria-selected="true"{/if}
                        >
                            {if $panel->getIcon()}<i class="bi bi-{$panel->getIcon()}"></i>{else}{$panel->getLabel()|eschtml}{/if}</a></li>
                {/foreach}
            </ul>
            <div class="tab-content">
                {foreach $controlSidebar->getPanels() as $k=>$panel}
                <div class="tab-pane {if $k==0}show active{/if}" id="control-sidebar-{$panel->getId()}-tab"
                    role="tabpanel" aria-labelledby="control-sidebar-{$panel->getId()}-tab"
                >
                    {$panel->getContent()}
                </div>
                {/foreach}
            </div>
        </div>
    </div>
    {/if}
</div>
