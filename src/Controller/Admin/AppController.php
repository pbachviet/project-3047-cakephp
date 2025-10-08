<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController as BaseController;
use Cake\Event\EventInterface;

class AppController extends BaseController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        // Enforce authentication ONLY in the admin prefix
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        // Allow the admin login/logout actions without being logged in
        // (adjust if your login is elsewhere)
        $this->Authentication->addUnauthenticatedActions(['login', 'logout', 'forgotPassword', 'resetPassword', 'register']);
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $controller = $this->request->getParam('controller');
        $action = $this->request->getParam('action');

        // Only use 'default' layout for the admin login page
        if ($controller === 'Admin' && in_array($action, ['login','forgotPassword','resetPassword', 'register'], true)) {
            $this->viewBuilder()->setLayout('default');
        } else {
            $this->viewBuilder()->setLayout('admin');
        } 
    }

}
