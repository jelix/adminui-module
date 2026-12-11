<?php
/**
 * @author   Laurent Jouanneau
 * @copyright 2026 Laurent Jouanneau
 * @link     http://jelix.org
 * @licence MIT
 */

class profileCtrl extends jController
{

    protected $requestAttributes = array(
        'adminui.context' => 'profile',
    );

    /**
     *
     */
    function index()
    {
        $rep = $this->getResponse('html');

        $tpl = new jTpl();


        $rep->body->assign('page_title', 'Profile');
        $rep->body->assign('sub_page_title', 'Your profile');
        $rep->body->assign('breadcrumb', array(
            array('url' => jUrl::get('adminui~default:index'), 'label' => 'Home', 'icon-class' => 'bi bi-speedometer2'),
            array('url' => '#', 'label' => 'Profile', 'icon-class' => 'bi bi-person-circle')
        ));
        $rep->body->assign('MAIN', $tpl->fetch('test~profile'));
        return $rep;
    }

    function changepassword()
    {
        $rep = $this->getResponse('html');
        $tpl = new jTpl();

        $rep->body->assign('page_title', 'Changing password');
        $rep->body->assign('MAIN', $tpl->fetch('test~changepassword'));
        return $rep;
    }

    function preferences()
    {
        $rep = $this->getResponse('html');
        $tpl = new jTpl();

        $rep->body->assign('page_title', 'Preferences');
        $rep->body->assign('MAIN', $tpl->fetch('test~preferences'));
        return $rep;
    }


}

