<?php
//    namespace App\Controller;
//
//    use App\Controller\AppController;
//
//    class HomepageController extends AppController
//    {
//        public function index()
//        {
//            $this->viewBuilder()->setLayout('ajax');
//        }
//    }


namespace App\Controller;

use App\Controller\AppController;
use Cake\ORM\TableRegistry;

class HomepageController extends AppController
{
    public function index()
    {
        $this->viewBuilder()->setLayout('ajax');
        $this->set('title', 'home');

        $products = TableRegistry::getTableLocator()->get('Products');
        $newProducts = $products->find('all')->orderByDesc('created_at')->limit(3);

        $bestProducts = $products->find('all')->orderByDesc('sales')->limit(3);
        $this->set('newProducts', $newProducts);
        $this->set('bestProducts', $bestProducts);
    }
}

