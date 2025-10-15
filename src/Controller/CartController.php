<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Http\Client;
use Cake\Http\Exception\NotFoundException;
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
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'product_name' => $product->product_name,
                'price' => $product->price,
                'quantity' => 1
            ];
        }

        $session->write('Cart', $cart);
        $this->Flash->success(__('{0} added to your cart.', $product->product_name));

        return $this->redirect($this->referer());
    }

    // View cart
    public function index()
    {
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];

        $total = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);

        $this->set(compact('cart', 'total'));
    }

    // Remove item from cart
    public function remove($id)
    {
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];

        if (isset($cart[$id])) {
            unset($cart[$id]);
            $session->write('Cart', $cart);
            $this->Flash->success(__('Item removed from your cart.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // Checkout page
    public function checkout()
    {
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];
    
        if (empty($cart)) {
            $this->Flash->error(__('Your cart is empty.'));
            return $this->redirect(['action' => 'index']);
        }
    
        // Calculate total quantity of all items
        $totalQuantity = array_sum(array_column($cart, 'quantity'));
        $maxTotalQuantity = 100;
    
        if ($totalQuantity > $maxTotalQuantity) {
            $contactUrl = $this->request->getAttribute('webroot') . 'contact';
            $contactLink = '<a href="' . $contactUrl . '" style="color:#ff914d; text-decoration:underline;">contact form</a>';
    
            $this->Flash->error(
                "We really appreciate big orders but for quantities over {$maxTotalQuantity}, please reach out via email, phone, or our {$contactLink} so we can assist you personally.",
                ['escape' => false]
            );
            return $this->redirect(['action' => 'index']);
        }
    
        // Recalculate totals from session cart
        $subtotal = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
        $tax = $subtotal * 0.1; // 8% tax
        $grandTotal = $subtotal + $tax;
    
        // Pass the grand total (including tax) to the checkout view
        $this->set(compact('cart', 'subtotal', 'tax', 'grandTotal'));
    }


    // Process checkout (save order + send email)
    public function processCheckout()
    {
        $this->request->allowMethod(['post']);
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];
    
        if (empty($cart)) {
            $this->Flash->error(__('Your cart is empty.'));
            return $this->redirect(['action' => 'index']);
        }
    
        // Recalculate totals based on current cart quantities
        $subtotal = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
        $tax = $subtotal * 0.1; // 10% tax
        $grandTotal = $subtotal + $tax;
    
        $ordersTable = $this->fetchTable('Orders');
        $orderItemsTable = $this->fetchTable('OrderItems');
    
        // Create new order
        $order = $ordersTable->newEmptyEntity();
        $order->order_number = 'ORD' . time();
        $order->full_name = $this->request->getData('full_name');
        $order->email = $this->request->getData('email');
        $order->address = $this->request->getData('address');
        $order->city = $this->request->getData('city');
        $order->postcode = $this->request->getData('postcode');
        $order->payment_method = $this->request->getData('payment_method');
        $order->subtotal = $subtotal;
        $order->tax = $tax;
        $order->total = $grandTotal;
    
        if ($ordersTable->save($order)) {
            // Save order items with correct quantities
            foreach ($cart as $item) {
                $orderItem = $orderItemsTable->newEmptyEntity();
                $orderItem->order_id = $order->id;
                $orderItem->product_name = $item['product_name'];
                $orderItem->price = $item['price'];
                $orderItem->quantity = $item['quantity'];
                $orderItemsTable->save($orderItem);
            }
    
            // Send confirmation email
            try {
                $mailer = new Mailer('default');
                $mailer->setTo($order->email)
                    ->setSubject('Order Confirmation - ' . $order->order_number)
                    ->setEmailFormat('html')
                    ->setViewVars([
                        'name' => $order->full_name,
                        'orderNumber' => $order->order_number,
                        'subtotal' => $subtotal,
                        'tax' => $tax,
                        'total' => $grandTotal,
                        'cart' => $cart
                    ])
                    ->viewBuilder()
                    ->setTemplate('order_confirmation');
    
                $mailer->deliver();
    
            } catch (\Exception $e) {
                $this->Flash->error(__('Order saved, but failed to send email: {0}', $e->getMessage()));
            }
    
            // Clear cart and show thank you page
            $session->delete('Cart');
            $this->set(['orderId' => $order->order_number, 'subtotal' => $subtotal, 'tax' => $tax, 'total' => $grandTotal]);
            return $this->render('thankyou');
        }
    
        $this->Flash->error(__('Unable to process your order. Please try again.'));
        return $this->redirect(['action' => 'checkout']);
    }


    // Apple Pay merchant validation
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

        $certPath = CONFIG . 'certs/applepay_cert.pem';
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
        ]), ['type' => 'json']);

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

    // Thank you page
    public function thankyou()
    {
        $orderId = $this->request->getQuery('orderId');
        $total = $this->request->getQuery('total');
        $this->set(compact('orderId', 'total'));
    }
    
    // Update quantity of a cart item
    public function updateQuantity()
    {
        $this->request->allowMethod(['post']);
        $id = $this->request->getData('id');
        $quantity = (int)$this->request->getData('quantity');
        $maxLimit = 100; 
    
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];
    
        if (!isset($cart[$id])) {
            $this->set([
                'success' => false,
                'message' => 'Item not found in cart',
                '_serialize' => ['success', 'message']
            ]);
            return;
        }
    
        if ($quantity < 1) {
            $quantity = 1; // enforce minimum
        }
    
        if ($quantity > $maxLimit) {
            $contactUrl = $this->request->getAttribute('webroot') . 'inquiry-page';
            $contactLink = '<a href="' . $contactUrl . '" style="color:#ff914d; text-decoration:underline;">contact form</a>';
    
            $this->set([
                'success' => false,
                'message' => "We really appreciate big orders but for quantities over {$maxLimit}, please use our {$contactLink}.",
                '_serialize' => ['success', 'message']
            ]);
            return;
        }
    
        // Update cart
        $cart[$id]['quantity'] = $quantity;
        $session->write('Cart', $cart);
    
        // Recalculate totals
        $total = $cart[$id]['price'] * $cart[$id]['quantity'];
        $subtotal = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
        $tax = $subtotal * 0.08; // apply same tax as checkout
        $grandTotal = $subtotal + $tax;
    
        $this->set([
            'success' => true,
            'total' => number_format($total, 2),
            'grandTotal' => number_format($grandTotal, 2),
            '_serialize' => ['success', 'total', 'grandTotal']
        ]);
    }

}
