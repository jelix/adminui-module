<?php
/**
 * @author   Laurent Jouanneau
 * @copyright 2019-2026 Laurent Jouanneau
 * @link     http://jelix.org
 * @licence MIT
 */

namespace Jelix\AdminUI\Responses;

/**
 * main HTML response for the UI. It show menu, navbar, sidebar etc.
 */
class AdminUIResponse extends AbstractHtmlResponse
{

    public $bodyTpl = 'adminui~main';
    public $bodyBareTplForError = 'adminui~main_bare';

    /**
     * @var \Jelix\AdminUI\UIManager
     */
    protected $uiManager;

    protected $previousResponseHadFullUI = false;

    public function __construct()
    {
        parent::__construct();

        $this->uiManager = new \Jelix\AdminUI\UIManager($this->_UIConfig);

        $currentResponse = \jApp::coord()->response;
        if (! $currentResponse) {
            $this->previousResponseHadFullUI = null;
        }
        else {
            $this->previousResponseHadFullUI = ($currentResponse instanceof AdminUIResponse);
        }
    }

    public function getUIManager()
    {
        return $this->uiManager;
    }

    public function setAdminUIContext(string $context): void
    {
        \jApp::coord()->request->setAttribute('adminui.context', $context);
    }

    protected function doAfterActions()
    {
        $showError = 0;
        if (intval($this->_httpStatusCode) >= 400) {
            $isAuthenticated = false;
            if (\jApp::isModuleEnabled('jauth') || \jApp::isModuleEnabled('jcommunity')) {
                $isAuthenticated = \jAuth::isConnected();
            }
            else if (\jApp::isModuleEnabled('authcore') && isset(\jApp::config()->sessionauth['authRequired'])) {
                $isAuthenticated = \jAuthentication::isCurrentUserAuthenticated();
            }
            if ($this->previousResponseHadFullUI !== null) {

                $showError = ($this->previousResponseHadFullUI && $isAuthenticated ? 1 : 2);
            }
            else {
                $showError = ($isAuthenticated ? 1 : 2);
            }
        }

        if ($showError < 2) {
            // no errors, let's show the full admin interface

            $rawContext = \jApp::coord()->request->getAttribute('adminui.context', '');

            $aliases = isset(\jApp::config()->adminui_context_aliases)
                ? (array)\jApp::config()->adminui_context_aliases
                : [];
            $canonicalContext = $rawContext;
            if ($rawContext !== '' && isset($aliases[$rawContext])) {
                $canonicalContext = $aliases[$rawContext];
            }

            if ($canonicalContext === '') {
                $canonicalContext = 'default';
            }

            $contextList = [$canonicalContext];
            foreach ($aliases as $alias => $target) {
                if ($target === $canonicalContext && !in_array($alias, $contextList, true)) {
                    $contextList[] = $alias;
                }
            }

            $event = new \Jelix\AdminUI\Event('adminui.global.loading', $this->uiManager, $contextList);
            \jEvent::notify($event);

            $event = new \Jelix\AdminUI\Event('adminui.context.loading', $this->uiManager, $contextList);
            \jEvent::notify($event);

            $this->setBodyAttributes(['data-adminui-context' => $canonicalContext]);

            $this->body->assign('navbar', $this->uiManager->navbar());
            $this->body->assign('sidebar', $this->uiManager->sidebar());
            $this->body->assign('controlSidebar', $this->uiManager->controlSidebar());
            $this->body->assign('footer', $this->uiManager->footer());
            $this->body->assign('brandClass', $this->_UIConfig->get('header.brand.smalltext') ? 'text-sm' : '');
            $this->body->assign('showPreloader', $this->_UIConfig->get('showPreloader'));
            $this->body->assignIfNone('breadcrumb', array());

            $this->showAppMetadata();
            $this->body->assignIfNone('page_title', '');
            $this->body->assignIfNone('sub_page_title', '');

            if ($showError ==0) {
                $this->body->assignIfNone('MAIN', '<p>Empty page</p>');
            }
            else {
                $this->showErrorPage();
            }
            if ($this->_UIConfig->get('darkmode')) {
                $this->setBodyAttributes(['data-bs-theme' => "dark"]);
            }
            $this->addBodyClass($this->uiManager->bodyCssClass());
        }
        else {
            // there is an error, let's show the error page
            $this->bodyTpl = $this->bodyBareTplForError;
            $this->showAppMetadata();
            $this->body->assignIfNone('page_title', '');
            $this->body->assignIfNone('sub_page_title', '');
            $this->showErrorPage();
            $cssClass = $this->_UIConfig->get('bareBodyCSSClass');
            if ($cssClass == '') {
                $cssClass = "login-page";
            }
            $this->addBodyClass($cssClass);
        }
    }
}
