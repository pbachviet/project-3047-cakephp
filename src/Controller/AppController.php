<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Application base controller (non-prefixed).
 * All controllers without a prefix extend this.
 */
class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

<<<<<<< HEAD
        // Load anything you want app-wide.
        // $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
=======

        // Force authentication for all /admin routes
        $this->Authentication->addUnauthenticatedActions(['login']);
>>>>>>> origin/main
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        // Put global allow/deny rules here if you want.
    }
}


    