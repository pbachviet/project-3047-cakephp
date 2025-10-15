<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

class OrdersController extends AppController
{
    /**
     * @var \App\Model\Table\OrdersTable
     */
    protected $Orders;

    public function initialize(): void
    {
        parent::initialize();
        $this->Orders = $this->getTableLocator()->get('Orders');
        $this->viewBuilder()->setLayout('admin');
    }

    public function index()
    {
        $orders = $this->paginate(
            $this->Orders->find('all')
                ->contain(['OrderItems'])
                ->orderBy(['Orders.created' => 'DESC']) 
        );

        $this->set(compact('orders'));
    }

    public function view($id = null)
    {
        $order = $this->Orders->get($id, contain: ['OrderItems']);
        $this->set(compact('order'));
    }
}
