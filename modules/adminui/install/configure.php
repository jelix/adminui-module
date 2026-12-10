<?php
/**
 * @author    Laurent Jouanneau
 * @copyright 2019-2026 Laurent Jouanneau
 * @link
 * @license    MIT
 */


class adminuiModuleConfigurator extends \Jelix\Installer\Module\Configurator {

    public function getDefaultParameters() {
        return array(
            'wwwfiles' => ''
        );
    }

    function configure(\Jelix\Installer\Module\API\ConfigurationHelpers $helpers)
    {

        $cli = $helpers->cli();
        $this->parameters['wwwfiles'] = $cli->askInChoice(
            'How to install web files of adminui?'.
            "\n   copy: adminlte source code will be copied into the www/ directory (not recommended)".
            "\n   filelink: a symbolic link into the www/ directory will point to the adminlte source code directory".
            "\n   vhost: you will configure your web server to set an alias to the adminlte source code directory",
            array('copy', 'vhost', 'filelink'),
            $this->parameters['wwwfiles']
        );

        $configIni = $helpers->getConfigIni();
        $configIni->setValue('theme', 'adminlte');
        $configIni->setValue('html', "\\Jelix\\AdminUI\\Responses\\AdminUIResponse", 'responses');
        $configIni->setValue('htmlerror', "\\Jelix\\AdminUI\\Responses\\AdminUIResponse", 'responses');
        $configIni->setValue('htmlbare', "\\Jelix\\AdminUI\\Responses\\AdminUIBareResponse", 'responses');
        $configIni->setValue('htmllogin', "\\Jelix\\AdminUI\\Responses\\AdminUILoginResponse", 'responses');
        $configIni->setValue('htmlregister', "\\Jelix\\AdminUI\\Responses\\AdminUIRegisterResponse", 'responses');
        $configIni->setValues(array(
            'adminlte.css' =>array(
                'adminlte-assets/css/adminlte.min.css',
                'adminlte-assets/css/adminlte-colors.min.css',
                'adminlte-assets/bootstrap-icons/bootstrap-icons.min.css',
                'adminui-assets/SourceSansPro/SourceSansPro.css',
                'adminui-assets/adminui.css',
            ),
            'adminlte.js' =>array(
                'adminlte-assets/overlayscrollbars.browser.es6.min.js',
                'adminlte-assets/popper.min.js',
                'adminlte-assets/bootstrap.min.js',
                'adminlte-assets/js/adminlte.min.js',
                'adminui-assets/adminui.js',
            ),

        ), 'webassets_common');


        $defaultValues = array(
            'appVersion' => '1.0.0',
            'appTitle' => 'Admin',
            'htmlLogo' => '<b>Admin</b>UI',
            'htmlLogoMini' => '<b>A</b>UI',
            'htmlCopyright' => '<strong>Copyright &copy; '.date('Y').' My Company</strong>.',
            'dashboardTemplate'=>'',
            'dashboardAuthRequired'=>'inherit',
            'sidebar.disableDashboardMenuItem' => false,
            'bodyCSSClass'=>"bg-body-tertiary",
            'bareBodyCSSClass'=>"bg-body-tertiary",
            'loginBodyCSSClass'=>"login-page",
            'registerBodyCSSClass'=>"register-page",
            'adminlteAssetsUrl'=> "adminlte-assets/",
            'fullScreenModeEnabled' => false,
            'darkmode' =>  false,
            'header.fixed' =>  false,
            'header.border' =>  true,
            'header.smalltext' =>  false,
            'header.color' =>  '',
            'header.brand.smalltext ' =>  false,
            'sidebar.collapsed' =>  false,
            'sidebar.fixed' =>  false,
            'sidebar.mini' =>  true,
            'sidebar.nav.flat.style' =>  false,
            'sidebar.nav.compact' =>  false,
            'sidebar.nav.child.indent' =>  false,
            'sidebar.nav.child.collapsed' =>  false,
            'sidebar.nav.smalltext ' =>  false,
            'sidebar.dark' =>  true,
            //'sidebar.current-item.color' =>  'primary',
            'footer.fixed' =>  false,
            'footer.smalltext ' =>  false,
            'body.smalltext ' =>  false,
        );

        foreach($defaultValues as $prop => $value) {
            // only set the configuration property if it does already exists
            if ($configIni->getValue($prop, 'adminui') === null) {
                $configIni->setValue($prop, $value, 'adminui');
            }
        }
    }
}
