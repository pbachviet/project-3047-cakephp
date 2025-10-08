<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Client;
use Cake\Http\Exception\NotFoundException;
use Cake\Event\EventInterface;
use Cake\Core\Configure;
use Cake\Mailer\Mailer; 

class CartController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setLayout('default');
        $this->loadComponent('Flash');
    }

    // Add product to cart
    public function add($id = null)
    {
        if (!$id) {
            throw new NotFoundException(__('Invalid product'));
        }

        $product = $this->fetchTable('Products')->get($id);
        $cart = $this->request->getSession()->read('Cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id] = [
                'product_name' => $product->product_name,
                'price' => $product->price,
                'quantity' => 1
            ];
        }

        $this->request->getSession()->write('Cart', $cart);
        $this->Flash->success(__('Added {0} to cart', $product->product_name));
        return $this->redirect($this->referer());
    }

    // View cart
    public function index()
    {
        $cart = $this->request->getSession()->read('Cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $this->set(compact('cart', 'total'));
    }

    // Remove item from cart
    public function remove($id)
    {
        $cart = $this->request->getSession()->read('Cart') ?? [];
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->request->getSession()->write('Cart', $cart);
            $this->Flash->success(__('Item removed from cart'));
        }
        return $this->redirect(['action' => 'index']);
    }

    // Checkout Page
    public function checkout()
    {
        $cart = $this->request->getSession()->read('Cart') ?? [];

        if (empty($cart)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['action' => 'index']);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $this->set(compact('cart', 'total'));
    }

    // Handle Checkout (after payment success)
    public function processCheckout()
    {
        $this->request->allowMethod(['post']);
        $cart = $this->request->getSession()->read('Cart') ?? [];

        if (empty($cart)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['action' => 'index']);
        }

        // Load Orders table
        $ordersTable = $this->fetchTable('Orders');
        $orderItemsTable = $this->fetchTable('OrderItems');

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Create new order entity
        $order = $ordersTable->newEmptyEntity();
        $order->order_number = 'ORD' . time();
        $order->full_name = $this->request->getData('full_name');
        $order->email = $this->request->getData('email');
        $order->address = $this->request->getData('address');
        $order->city = $this->request->getData('city');
        $order->postcode = $this->request->getData('postcode');
        $order->payment_method = $this->request->getData('payment_method');
        $order->total = $total;

        if ($ordersTable->save($order)) {
            // Save each item
            foreach ($cart as $productId => $item) {
                $orderItem = $orderItemsTable->newEmptyEntity();
                $orderItem->order_id = $order->id;
                $orderItem->product_name = $item['product_name'];
                $orderItem->price = $item['price'];
                $orderItem->quantity = $item['quantity'];
                $orderItemsTable->save($orderItem);
            }

            // Send order confirmation email
            $mailer = new Mailer('default');
            $mailer->setFrom([env('EMAIL_FROM') => 'Salty & Bold'])
                ->setTo($order->email)
                ->setSubject('Your Order Confirmation - ' . $order->order_number)
                ->setEmailFormat('html')
                ->setViewVars([
                    'name' => $order->full_name,
                    'orderNumber' => $order->order_number,
                    'total' => $total,
                    'cart' => $cart
                ]);

            $mailer->viewBuilder()->setTemplate('order_confirmation');
            $mailer->deliver();

            // Clear cart
            $this->request->getSession()->delete('Cart');

            $this->set([
                'orderId' => $order->order_number,
                'total' => $total
            ]);
            $this->render('thankyou');
        } else {
            $this->Flash->error('Unable to save your order. Please try again.');
            return $this->redirect(['action' => 'checkout']);
        }
    }

    public function validateMerchant()
    {
        $this->request->allowMethod(['post']);
        $data = $this->request->getData();

        if (empty($data['validationURL'])) {
            throw new NotFoundException('Missing validation URL.');
        }

        $validationURL = $data['validationURL'];
        $merchantIdentifier = Configure::read('ApplePay.merchantIdentifier');
        $displayName = Configure::read('ApplePay.displayName') ?? 'Salty & Bold';
        $domainName = Configure::read('ApplePay.domainName') ?? $this->request->getUri()->getHost();

        // Load your Apple Pay certificate
        $certPath = CONFIG . 'certs/applepay_cert.pem'; // Example path
        $keyPath = CONFIG . 'certs/applepay_key.key';
        $certPassword = Configure::read('ApplePay.certPassword') ?? null;

        $http = new Client([
            'ssl_verify_peer' => false,
            'ssl_verify_host' => false,
            'pem' => $certPath,
            'pemPassPhrase' => $certPassword,
            'ssl_key' => $keyPath,
        ]);

        $response = $http->post($validationURL, json_encode([
            'merchantIdentifier' => $merchantIdentifier,
            'displayName' => $displayName,
            'initiative' => 'web',
            'initiativeContext' => $domainName,
        ]), [
            'type' => 'json',
        ]);

        if (!$response->isOk()) {
            $this->response = $this->response->withStatus(400);
            $this->set([
                'success' => false,
                'message' => 'Merchant validation failed',
                '_serialize' => ['success', 'message']
            ]);
            return;
        }

        $merchantSession = $response->getJson();
        $this->set([
            'merchantSession' => $merchantSession,
            '_serialize' => ['merchantSession']
        ]);
    }

    public function thankyou()
    {
        $orderId = $this->request->getQuery('orderId') ?? null;
        $total = $this->request->getQuery('total') ?? null;

        $this->set(compact('orderId', 'total'));
    }

}
