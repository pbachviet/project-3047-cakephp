<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Cake\ORM\TableRegistry;

class ReportsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setLayout('admin');
    }

    public function sales()
    {
        $ordersTable = TableRegistry::getTableLocator()->get('Orders');
        $orderItemsTable = TableRegistry::getTableLocator()->get('OrderItems');

        // --- Total sales (based on price * quantity) ---
        $totalSales = $orderItemsTable->find()
            ->select(['sum' => 'SUM(price * quantity)'])
            ->first()
            ->sum ?? 0;

        // --- Total items sold ---
        $itemsSold = $orderItemsTable->find()
            ->select(['sum' => 'SUM(quantity)'])
            ->first()
            ->sum ?? 0;

        // --- Monthly sales breakdown ---
        $monthlyData = $ordersTable->find()
            ->select([
                'month' => "DATE_FORMAT(created, '%b %Y')",
                'sales' => 'SUM(total)'
            ])
            ->groupBy("DATE_FORMAT(created, '%Y-%m')")
            ->orderBy(['MIN(created)' => 'ASC'])
            ->enableHydration(false)
            ->toArray();

        $this->set(compact('totalSales', 'itemsSold', 'monthlyData'));
    }
}
