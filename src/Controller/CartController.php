<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Client;
use Cake\Http\Exception\NotFoundException;
use Cake\Event\EventInterface;
use Cake\Core\Configure;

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
        $data = $this->request->getData();
        $cart = $this->request->getSession()->read('Cart') ?? [];

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Normally you’d verify payment server-side (PayPal webhook / Apple Pay token)
        // For now, assume success:
        $orderId = 'ORD' . time();

        // Clear cart
        $this->request->getSession()->delete('Cart');

        $this->set(compact('orderId', 'total'));
        $this->render('thankyou');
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
