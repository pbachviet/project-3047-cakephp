<?php

namespace App\Controller;

use App\Controller\AppController;

class UploadNewProductsPageController extends AppController{

    public function index(){

        $this->viewBuilder()->setLayout('ajax');
    }
}
