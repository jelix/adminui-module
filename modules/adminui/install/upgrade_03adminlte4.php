<?php

use Jelix\IniFile\IniModifier;

/**
 * @author     Laurent Jouanneau
 * @copyright  2026 Laurent Jouanneau
 * @licence    MIT
 */

class adminuiModuleUpgrader_03adminlte4 extends \Jelix\Installer\Module\Installer {

    protected $targetVersions = array('2.0.0');
    protected $date = '2026-12-10';

    function install(\Jelix\Installer\Module\API\InstallHelpers $helpers)
    {
        $helpers->declareGlobalWebAssets('adminlte',
            array(
                'css' => array(
                    'adminlte-assets/css/adminlte.min.css',
                    'adminlte-assets/css/adminlte-colors.min.css',
                    'adminlte-assets/bootstrap-icons/bootstrap-icons.min.css',
                    'adminui-assets/SourceSansPro/SourceSansPro.css',
                    'adminui-assets/adminui.css',
                ),
                'js' =>array(
                    'adminlte-assets/overlayscrollbars.browser.es6.min.js',
                    'adminlte-assets/popper.min.js',
                    'adminlte-assets/bootstrap.min.js',
                    'adminlte-assets/js/adminlte.min.js',
                    'adminui-assets/adminui.js',
                ),
            ),
            'common', true
        );

        $helpers->removeGlobalWebAssets('adminlte-bootstrap', 'common');
        $helpers->removeGlobalWebAssets('adminlte-fontawesome', 'common');
        $helpers->removeGlobalWebAssets('knob', 'common');
        $helpers->removeGlobalWebAssets('daterangepicker', 'common');
        $helpers->removeGlobalWebAssets('jqvmap', 'common');
        $helpers->removeGlobalWebAssets('sparkline', 'common');
        $helpers->removeGlobalWebAssets('chartjs', 'common');
        $helpers->removeGlobalWebAssets('summernote', 'common');
        $helpers->removeGlobalWebAssets('moment', 'common');
        $helpers->removeGlobalWebAssets('tempusdominus', 'common');

        $config = $helpers->getConfigIni();
        $config->removeValue('header.darktext', 'adminui');

        foreach($config as $configFile) {
            if ($configFile instanceof IniModifier) {
                $configFile->renameValue('disableDashboardMenuItem', 'sidebar.disableDashboardMenuItem', 'adminui');
            }
        }
    }
}
