<?php
/**
 * @author   Laurent Jouanneau
 * @copyright 2022-2026 Laurent Jouanneau
 * @link     http://jelix.org
 * @licence MIT
 */

namespace Jelix\AdminUI;

class UIConfig {

    /**
     * @var array
     */
    protected $config;

    function __construct(array $config) {

        $this->config = array_merge(
            array(
                'appVersion' =>  '',
                'htmlLogo' =>  '<b>Admin</b>',
                'htmlLogoMini' =>  '',
                'htmlCopyright' =>  '',

                'bodyCSSClass' =>  '',
                'bareBodyCSSClass' =>  'login-page',
                'loginBodyCSSClass' =>  'login-page',
                'registerBodyCSSClass' =>  'register-page',
                'adminlteAssetsUrl' =>  '',

                'dashboardTemplate' =>  '',
                'dashboardAuthRequired'=> 'inherit',
                'fullScreenModeEnabled' => false,

                'showPreloader' => false,

                // activate the dark mode
                'darkmode' =>  false,

                'header.fixed' =>  false,
                'header.border' =>  true,
                'header.smalltext' =>  false,

                // text-bg-* see https://adminlte.io/themes/v4/UI/colors.html
                'header.color' =>  '',

                //'header.darktext' =>  false,

                'header.brand.smalltext ' =>  false,

                'sidebar.disableDashboardMenuItem' =>  false,
                'sidebar.collapsed' =>  false,
                'sidebar.fixed' =>  false,
                'sidebar.mini' =>  true,
                'sidebar.nav.flat.style' =>  false,
                'sidebar.nav.compact' =>  false,
                'sidebar.nav.child.indent' =>  false,
                'sidebar.nav.child.collapsed' =>  false,
                'sidebar.nav.smalltext ' =>  false,
                'sidebar.dark' =>  true,

                'footer.fixed' =>  false,
                'footer.smalltext ' =>  false,

                'body.smalltext ' =>  false,
            ),
            $config
        );

    }
    
    public function get($name)
    {
        if (isset($this->config[$name]))
        {
            return $this->config[$name];
        }
        return null;
    }


    function setFullScreenModeAvailable($enable = true)
    {
        $this->config['fullScreenModeEnabled'] = $enable;
    }

    function isFullScreenModeAvailable()
    {
        return $this->config['fullScreenModeEnabled'];
    }


    public function set($name, $value)
    {
        $this->config[$name] = $value;
    }
}
