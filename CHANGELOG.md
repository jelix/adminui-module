Changelog
=========


2.0.0-pre
----------

New features:

- Support of contexts:  a context determines what is displayed in the navbar, sidebar, control sidebar, etc.
  So in a same application, you can have different menus or navbar items, depending on the page you display.

Other changes:

- Upgrade AdminLTE from 3.12 to 4.10, and so from Bootstrap 4 to Bootstrap 5.
- no more dependencies to the `almasaeed2010/adminlte` package, as it does not contain no more all "plugins" assets.
  all web assets are now bundled into the module
- it does not require jQuery any more. 
- The display of the menu item search into the sidebar is now triggered by
  the method `SideBar::showMenuItemSearch()`, not by the configuration 
  parameter `disableDashboardMenuItem`.
- the configuration parameter `disableDashboardMenuItem` has been renamed to `sidebar.disableDashboardMenuItem`.
- Predefined sub menus and the dashboard menu item are not initialized automatically anymore into the sidebar.
  The application should call these new methods `SideBar::addPredefinedSubMenus()`
  and `SideBar::addDashboardMenuItem()` when setting up the sidebar.
- When calling the new method `SideBar::addDashboardMenuItem()`, the dashboard menu item is shown
  only if the configuration parameter `sidebar.disableDashboardMenuItem` is true.
- The `adminui.loading` event is replaced by two events: `adminui.global.loading` (common UI) and
  `adminui.context.loading` (context-specific UI), both using the new `\Jelix\AdminUI\Event` class.

Migration instructions:

- read [the migration guide of AdminLTE](https://adminlte.io/themes/v4/docs/migration.html) to know how to migrate your templates. 
- change your vhost alias for adminlte-assets, to the  modules/adminui/www/adminlte-assets/ directory
- During the setup of your application menu:
  - If your application is using predefined submenus of the sidebar (`crud`, `refdata`, `users`, `system`), 
    you must call the new method `SideBar::addPredefinedSubMenus()`
  - If you want keep the dashboard menu item into the sidebar, call `SideBar::addDashboardMenuItem()`
- migrate your listener on `adminui.loading` by a listener on `adminui.global.loading` (and optionnaly a listener
  on the `adminui.context.loading` event)


1.1.1
-----

- New parameter `$showLabel` to the `DropDown` constructor and its child class, to show the label in the navbar item
- Fix templates: use `fa` icon class instead of `fas` or `far`. Some icons are not visible with `fas` or `far`.
- Fix configurator: set the current year into the default copyright

1.1.0
-----

- New response objects for login and register pages. There are also new html response
  code: `htmlbare` and `htmlregister`.
- New predefined submenu for users management. You can add menu items into the
  new submenu having the id `users`.
- New jmessagetoast template plugin to display messages of jMessage
- New config parameter `dashboardAuthRequired` to force authentication on the dashboard.
  If its value is `inherit`, it allows to inherit from the auth requirement from 
  the jauth or authcore modules.
- new `meta_adminui` meta plugin for templates, to set the page title, sub-title
  from a template. Useful when you want to overwrite values defined by an 
  external module, simply by overriding template.
- Fix: don't show UI on error pages if it is not relevant
- Fix display of the password score into the password editor widget
- Fix behavior of readonly checkboxes: they should be disabled.
- Mark the module as compatible with futur Jelix 1.9.0-beta.1.

1.0.2
-----

- add a template plugin: pagelinksadminui

1.0.1
-----

- Customize widgets: new password editor widget of Jelix 1.8 
- Fix PHP8 deprecated errors into `NavBar\Link`
- Fix Forms widgets: fix display of htmleditor, wikieditor and textarea values.
- Fix HTML of navbar_dropdown_usermenu.tpl
- Fix dashboard_small_box.tml: switch information/title
- tests: fix composer.json issues and use PHP 8.3
- tests: use Jelix 1.8
- More details into README.md and forms doc

1.0.0
-----

First stable release.
