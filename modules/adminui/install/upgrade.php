<?php

/**
 * @author     Laurent Jouanneau
 * @copyright  2019-2026 Laurent Jouanneau
 * @licence    MIT
 */

class adminuiModuleUpgrader extends \Jelix\Installer\Module\Installer
{

    public function install(Jelix\Installer\Module\API\InstallHelpers $helpers)
    {
        $helpers->setupModuleWebFiles(
            $this->getParameter('wwwfiles'),
            'adminlte',
            __DIR__ . '/../www/adminui-assets'
        );

        $helpers->setupModuleWebFiles(
            $this->getParameter('wwwfiles'),
            'adminlte-assets',
            __DIR__ . '/../www/adminlte-assets'
        );
    }
}
