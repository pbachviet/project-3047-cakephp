<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

class OrdersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('Orders');
        $this->loadModel('OrderItems');
        $this->loadComponent('Authentication.Authentication');
        $this->viewBuilder()->setLayout('default');
    }

    public function processCheckout()
    {
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];

        if (empty($cart)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $order = $this->Orders->newEmptyEntity();
            $order = $this->Orders->patchEntity($order, [
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'address' => $data['address'],
                'city' => $data['city'],
                'postcode' => $data['postcode'],
                'payment_method' => $data['payment_method'],
                'payment_reference' => $data['stripePaymentMethodId'] ?? $data['paypalOrderId'] ?? null,
                'total' => $total,
                'status' => 'Pending'
            ]);

            if ($this->Orders->save($order)) {
                // Save each item
                foreach ($cart as $item) {
                    $orderItem = $this->OrderItems->newEntity([
                        'order_id' => $order->id,
                        'product_name' => $item['product_name'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price']
                    ]);
                    $this->OrderItems->save($orderItem);
                }

                // Clear cart session
                $session->delete('Cart');

                // Redirect to thank you page
                return $this->redirect(['action' => 'thankyou', $order->id]);
            } else {
                $this->Flash->error('Unable to process your order. Please try again.');
            }
        }
    }

    public function thankyou($orderId = null)
    {
        $order = $this->Orders->get($orderId, ['contain' => ['OrderItems']]);
        $this->set(compact('order'));
    }
}
