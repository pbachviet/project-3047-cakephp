<?php
    namespace App\Controller;

    use App\Controller\AppController;

    class HomepageController extends AppController
    {
        public function index()
        {
            $this->viewBuilder()->setLayout('ajax');
        }
    }