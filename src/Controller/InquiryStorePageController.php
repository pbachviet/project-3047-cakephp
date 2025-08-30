<?php

namespace App\Controller;

use App\Controller\AppController;

class InquiryStorePageController extends AppController{

    public function index(){

        $this->viewBuilder()->setLayout('ajax');
    }
}
