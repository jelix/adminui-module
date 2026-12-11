<?php
/**
 * @author   Laurent Jouanneau
 * @copyright 2019-2026 Laurent Jouanneau
 * @link     http://jelix.org
 * @licence MIT
 */

use Jelix\AdminUI\Dashboard\HtmlBox;
use Jelix\AdminUI\Dashboard\SmallBox;
use Jelix\AdminUI\Dashboard\SmallBox2;
use Jelix\AdminUI\Link;
use Jelix\AdminUI\SideBar\JelixLinkMenuItem;
use Jelix\AdminUI\SideBar\SubMenu;
use Jelix\AdminUI\SideBar\LinkMenuItem;
use Jelix\AdminUI\ControlSideBar\Panel;

class adminuiListener extends jEventListener
{

    protected $eventMapping = array(
        'adminui.global.loading' => 'onAdminUIGlobalLoading',
        'adminui.context.loading' => 'onAdminUIContextLoading',
        'adminui.dashboard.loading' => 'onDashboardLoading'
    );

    /**
     * @param \Jelix\AdminUI\Event $event
     */
    function onAdminUIGlobalLoading($event) {
        /** @var \Jelix\AdminUI\UIManager $uim */
        $uim = $event->UI();

        // ------------- Navigation bar
        //$uim->navbar()->setColor('blue', true);

        $item = new \Jelix\AdminUI\NavBar\Link(jApp::urlBasePath(), 'Home');
        $uim->navbar()->addLeftItem($item);

        $item = new \Jelix\AdminUI\NavBar\Link('#', 'Contact');
        $uim->navbar()->addLeftItem($item);

        $uim->config()->setFullScreenModeAvailable();

        $item = new \Jelix\AdminUI\NavBar\DropDown('foo', 'bars', 20);
        $item->setBadgePill(17, $item::BADGE_PILL_SUCCESS);
        $item->setHeader('super foo');
        $item->setFooter(new Link('https://jelix.org', 'Go to Jelix.org'));
        $item->setContent('<p class="text-sm">Hello world</p>');
        $uim->navbar()->addItem($item);

        $menu = new \Jelix\AdminUI\NavBar\DropDownMenu('liens', 'bookmark', 10, true);
        $menu->setBadgePill(3, $item::BADGE_PILL_DANGER);
        $menu->addLink(new Link('https://jelix.org', 'Go to Jelix.org', true));
        $menu->addLink(new Link('https://mozilla.org', 'Mozilla', true));
        $menu->addLink(new Link('https://php.net', 'PHP', true));
        $uim->navbar()->addItem($menu);

        $accountMenu = $uim->navbar()->accountMenu();
        //$accountMenu->setNotAuthenticated(jUrl::get('test~default:login'));
        $accountMenu->setAuthenticated('laurent', 'Laurent',
            jUrl::get('test~default:login'),
            jUrl::get('test~profile:index'),
            \jApp::urlBasePath().'adminlte-assets/assets/img/user2-160x160.jpg');
        $accountMenu->addLink(new Link('#prefs', 'Your preferences'));

        $messagesMenu = new \Jelix\AdminUI\NavBar\DropDownMessages('#messages', 'Chat', 'chat-text');
        $uim->navbar()->addItem($messagesMenu);

        $messagesMenu->createAddMessage('first subject', '#firstmsg', '2019-08-01 10:30', 'Laurent');
        $messagesMenu->createAddMessage('second subject', '#secondmsg', '2019-08-02 15:30', 'Dave');
        $messagesMenu->createAddMessage('third subject', '#thirdmsg', '2019-08-05 18:10', 'Mickael');

        $notifications = new \Jelix\AdminUI\NavBar\DropDownNotifications('#notifs');
        $uim->navbar()->addItem($notifications);
        $notifications->createAddNotification('first notification', '#firstnotif', '2022-02-01 12:00', 'envelope');
        $notifications->createAddNotification( 'second notification', '#secondnotif', '2022-02-01 15:00', 'people-fill');
        $notifications->createAddNotification('third notification', '#thirdnotif', '2022-02-01 16:00', 'file-earmark-fill');
        $notifications->createAddNotification('notification number four', '#fournotif', '2022-01-30 08:00');



        // ------------- Sidebar bar
        $sidebar = $uim->sidebar();
        if ($event->isInContext('default')) {
            $sidebar->addDashboardMenuItem();
        }
        else {
            $sidebar->addMenuItem(new JelixLinkMenuItem('Back to main page', 'test~default:index', array(),'house'));
        }


        //$uim->sidebar()->setColor('cyan', true);

        // ---------------- Control sidebar

        $tpl = new jTpl();
        $prefPanel = new Panel('settings', 'Settings', 'cog', 10);
        $prefPanel->setContent($tpl->fetch('test~control_sidebar_settings'));
        $uim->controlSidebar()->addPanel($prefPanel);

        $homePanel = new Panel('home', 'Activity', 'home', 5);
        $homePanel->setContent($tpl->fetch('test~control_sidebar_activity'));
        $uim->controlSidebar()->addPanel($homePanel);
    }

    /**
     * @param \Jelix\AdminUI\Event $event
     */
    function onAdminUIContextLoading($event)
    {
        /** @var \Jelix\AdminUI\UIManager $uim */
        $uim = $event->UI();
        $sidebar = $uim->sidebar();

        if ($event->isInContext('default')) {
            $sidebar->addPredefinedSubMenus();

            $navigation = new SubMenu('nav', 'Navigation', 10);
            $dashboard = new SubMenu('pages', 'Pages', 10);
            $dashboard->setIcon('book');
            $dashboard->addJelixLinkItem('index test', 'test~default:index', array(), 'circle');
            $dashboard->addJelixLinkItem('index adminui', 'adminui~default:index', array(),'circle');
            $dashboard->addJelixLinkItem('form', 'test~default:form', array(),'edit');
            $dashboard->addJelixLinkItem('profile context', 'test~profile:index', array(),'person');
            $dashboard->addJelixLinkItem('err404', 'test~default:error404', array(),'edit');
            $dashboard->addJelixLinkItem('err500', 'test~default:error500', array(),'edit');
            $dashboard->addJelixLinkItem('login', 'test~default:login', array(),'edit');
            $navigation->addMenuItem($dashboard);

            $layout = new SubMenu('layout', 'Layout Options', 20);
            $layout->setIcon('copy');
            $layout->setBadgePill(4);
            $layout->addLinkItem('Top Navigation', '#top-nav', 'circle');
            $layout->addLinkItem('Boxed', '#boxed', 'circle');
            $layout->addLinkItem('Fixed', '#fixed', 'circle');
            $layout->addLinkItem('Collapsed Sidebar', '#collapsed-sidebar', 'circle');
            $navigation->addMenuItem($layout);

            $widget = $navigation->addLinkItem('Widgets', '#widgets', 'th');
            $widget->setOrder(30);
            $widget->setBadgePill('new', $widget::BADGE_PILL_SUCCESS);

            $multilevel =  new SubMenu('multilevel', 'Multilevel', 40);
            $multilevel->setIcon('share');
            $level1 = $multilevel->addLinkItem('Level One 1', '#', 'circle-fill');
            $level1->setOrder(10);
            $level1->setBadgePill('5', $widget::BADGE_PILL_SUCCESS, 'a');
            $level1->setBadgePill('8', $widget::BADGE_PILL_WARNING, 'b');
            $level1->setBadgePill('2', $widget::BADGE_PILL_DANGER, 'c');
            $levelone =  new SubMenu('levelone', 'Level One 2', 20);
            $levelone->setIcon('circle-fill');
            $levelone->addLinkItem('Level Two 1', '#', 'circle')->setOrder(10);
            $leveltwo =  new SubMenu('leveltwo', 'Level Two 2', 20);
            $leveltwo->setIcon('circle');
            $leveltwo->addLinkItem('Level three 1', '#', 'record-circle-fill')->setOrder(10);
            $item = $leveltwo->addLinkItem('Level three 2', '#', 'record-circle-fill');
            $item->setOrder(20);
            //$item->setActive();
            $leveltwo->addLinkItem('Level three 3', '#', 'record-circle-fill')->setOrder(30);
            $levelone->addMenuItem($leveltwo);
            $multilevel->addMenuItem($levelone);
            $multilevel->addLinkItem('Level One 3', '#', 'circle-fill')->setOrder(30);

            $navigation->addMenuItem($multilevel);

            $sidebar->addMenuItem($navigation);

            $sidebar->getSubMenu('system')->addLinkItem('Configuration', '#');
        }
        elseif ($event->isInContext('profile')) {
            $navigation = new SubMenu('profile', 'My profile', 10);
            $navigation->addMenuItem(new JelixLinkMenuItem('Edit Profile', 'test~profile:index', array(),'person'));
            $navigation->addMenuItem(new JelixLinkMenuItem('Change Password', 'test~profile:changepassword', array(),'lock'));
            $navigation->addMenuItem(new JelixLinkMenuItem('Preferences', 'test~profile:preferences', array(),'ui-radios'));
            $sidebar->addMenuItem($navigation);
        }
    }

    /**
     * @param jEvent $event
     */
    function onDashboardLoading($event) {
        /** @var Jelix\AdminUI\Dashboard\Items $dashboard */
        $dashboard = $event->dashboardItems;
        $dashboard->addBox(new SmallBox('neworder', 'New Orders', '150','#', 'bi bi-bag', 'bg-info'));
        $dashboard->addBox(new SmallBox('bouncerate', 'Bounce Rate', '53%', '#', 'bi bi-bar-chart', 'bg-success'));
        $dashboard->addBox(new SmallBox2('cpu', 'CPU Traffic', '90%', 'bi bi-gear', 'bg-info'));
        $dashboard->addBox(new SmallBox2('sales', 'Sales', '760', 'bi bi-cart', 'bg-success'));
        $dashboard->addBox(new SmallBox2('newmembers', 'New Members', '2,000', 'bi bi-people', 'bg-warning'));

        $tpl = new jTpl();
        $tpl->assign('urlAdminLteAssets', \jApp::urlBasePath().\jApp::config()->adminui['adminlteAssetsUrl']);
        $dashboard->addBox(new HtmlBox('chatbox', $tpl->fetch('test~dashboard_chatbox')));
        $dashboard->addBox(new HtmlBox('tabs_custom', $tpl->fetch('test~dashboard_tabs_custom')));
        $dashboard->addBox(new HtmlBox('todolist', $tpl->fetch('test~dashboard_todolist')));
        $dashboard->addBox(new HtmlBox('calendar', $tpl->fetch('test~dashboard_calendar')));
        $dashboard->addBox(new HtmlBox('map', $tpl->fetch('test~dashboard_map')));
        $dashboard->addBox(new HtmlBox('sales_graph', $tpl->fetch('test~dashboard_sales_graph')));

        $dashboard->addTemplate(new Jelix\AdminUI\Dashboard\Template('template2', 'test~dashboard_template2'));
        $dashboard->addTemplate(new Jelix\AdminUI\Dashboard\Template('template3', 'test~dashboard_template3'));
    }
}
