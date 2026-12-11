<?php
/**
 * @author   Laurent Jouanneau
 * @copyright 2019-2026 Laurent Jouanneau
 * @link     http://jelix.org
 * @licence MIT
 */

namespace Jelix\AdminUI;
use Jelix\AdminUI\Bar\Bar;
use Jelix\AdminUI\SideBar\LinkMenuItem;
use Jelix\AdminUI\SideBar\SubMenu;

class SideBar extends Bar {


    protected $topMenu = null;

    protected $menuItemSearchEnabled = false;

    function __construct(UIConfig $config)
    {
        parent::__construct($config);
        $this->topMenu = new SubMenu('top', '');
    }

    /**
     * Adds the dashboard menu item at the top of the sidebar.
     *
     * It may be not added if the configuration disable the dashboard menu item
     *
     * @return bool true if the item is shown
     * @throws \jExceptionSelector
     */
    function addDashboardMenuItem($icon = 'activity')
    {
        if (!$this->_config->get('sidebar.disableDashboardMenuItem')) {
            $url = new LinkMenuItem(
                \jLocale::get('adminui~ui.menu.item.dashboard'),
                \jUrl::get('adminui~default:index'),
                $icon, 0);
            $this->topMenu->addMenuItem($url);
            return true;
        }
        return false;
    }

    /**
     * Creates some classical sub menus for CRUDS, reference data, users management
     * and system configuration.
     *
     * @return void
     * @throws \jExceptionSelector
     */
    function addPredefinedSubMenus()
    {
        $crud = new SubMenu('crud', \jLocale::get('adminui~ui.menu.item.crud'), 70);
        $this->topMenu->addMenuItem($crud);
        $refdata = new SubMenu('refdata', \jLocale::get('adminui~ui.menu.item.refdata'), 80);
        $this->topMenu->addMenuItem($refdata);
        $system = new SubMenu('users', \jLocale::get('adminui~ui.menu.item.users'), 90);
        $this->topMenu->addMenuItem($system);
        $system = new SubMenu('system', \jLocale::get('adminui~ui.menu.item.system'), 100);
        $this->topMenu->addMenuItem($system);
    }

    function addMenuItem(SideBar\MenuItem $menuItem) {
        $this->topMenu->addMenuItem($menuItem);
    }

    protected $subMenus = array();

    function getMenuItems() {
        return $this->topMenu->getChildren();
    }

    /**
     * Search recursively a submenu
     *
     * @param string $menuId the id of the submenu
     * @return SubMenu|null
     */
    function getSubMenu($menuId) {
        if (!isset($this->subMenus[$menuId])) {
            $menu = $this->topMenu->getSubMenu($menuId);
            if ($menu) {
                $this->subMenus[$menuId] = $menu;
            }
            else {
                return null;
            }
        }
        return $this->subMenus[$menuId];
    }

    function showMenuItemSearch($enable = true)
    {
        $this->menuItemSearchEnabled = $enable;
    }

    function isSearchFormMenuEnabled()
    {
        return $this->menuItemSearchEnabled;
    }

    /**
     * @param string $selectedItemcolor name of the selected item into the menu
     * @param boolean $darkmode tell if the background is dark or not
     * @return void
     */
    function setColor($selectedItemcolor, $darkmode)
    {
        $this->_config->set('sidebar.current-item.color', $selectedItemcolor);
        $this->_config->set('sidebar.dark', $darkmode);
    }


    function cssClass()
    {
        // return 'sidebar-'.$this->_config->get('sidebar.current-item.color')
        return 'bg-body-secondary shadow';
    }

    function dataThemeAttribute()
    {
        return $this->_config->get('sidebar.dark') ? 'dark' : '';
    }

    function navCssClass()
    {
        return
            ($this->_config->get('sidebar.nav.flat.style')?' nav-flat':'').
            ($this->_config->get('sidebar.nav.compact')?' nav-compact':'').
            ($this->_config->get('sidebar.nav.child.indent')?' nav-child-indent':'').
            ($this->_config->get('sidebar.nav.child.collapsed')?' nav-collapse-hide-child':'').
            ($this->_config->get('sidebar.nav.smalltext')?' text-sm':'')
            ;
    }
}
