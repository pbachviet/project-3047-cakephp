<?php

namespace App\Controller;

use App\Controller\AppController;

class InquiryPageController extends AppController{

    public function index(){

        $this->viewBuilder()->setLayout('ajax');
    }
}

