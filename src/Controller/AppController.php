<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        
        $this->loadComponent('Flash');

        $this->viewBuilder()->setLayout('default');
    }

    public function beforeRender(EventInterface $event)
    {
        // expose the logged-in user (if any) to views
        $this->set('identity', $this->request->getAttribute('identity'));
    }
}

    