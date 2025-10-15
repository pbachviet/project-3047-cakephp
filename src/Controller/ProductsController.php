<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;

use Stripe\Stripe;
use Stripe\PaymentIntent;

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/5/en/controllers/pages-controller.html
 */

class ProductsController extends AppController
{
    protected string $modelClass = 'Products';

    protected $Categories;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setLayout('default');

        $this->Categories = $this->fetchTable('Categories');
    }

    public function index()
    {
        $query = $this->Products
            ->find()
            ->contain(['Categories']);

        $products = $this->paginate($query);
        $this->set(compact('products'));
    }

    public function view($id = null)
    {
        $product = $this->Products->get($id, contain: ['Categories']);
        $this->set(compact('product'));
    }

    public function add()
    {
        $product = $this->Products->newEmptyEntity();

        if ($this->request->is('post')) {
            $product = $this->Products->patchEntity($product, $this->request->getData());

            $file = $this->request->getData('product_picture');
            if ($file && $file->getError() === UPLOAD_ERR_OK) {
                $ext     = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
                $newName = uniqid('img_', true) . '.' . $ext;
                $target  = WWW_ROOT . 'img' . DS . 'uploads' . DS . $newName;

                if (!is_dir(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                $file->moveTo($target);
                $product->image_url = 'uploads/' . $newName;
            }

            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }

        $categories = $this->Categories->find('list', limit: 200)->all();

        $this->set(compact('product', 'categories'));
    }

    public function edit($id = null)
    {
        $product = $this->Products->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product, $this->request->getData());

            $file = $this->request->getData('product_picture');
            if ($file && $file->getError() === UPLOAD_ERR_OK) {
                $ext     = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
                $newName = uniqid('img_', true) . '.' . $ext;
                $target  = WWW_ROOT . 'img' . DS . 'uploads' . DS . $newName;

                if (!is_dir(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                $file->moveTo($target);
                $product->image_url = 'uploads/' . $newName;
            }

            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }

        $categories = $this->Categories->find('list', limit: 200)->all();

        $this->set(compact('product', 'categories'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);

        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function addToCart($productId)
    {
        $this->request->allowMethod(['post']);
        $product = $this->Products->get($productId);
    
        $quantity = (int)$this->request->getData('quantity') ?: 1;
        $maxTotalQuantity = 100;
    
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];
    
        // Check stock availability
        $existingQty = $cart[$productId]['quantity'] ?? 0;
        $newQty = $existingQty + $quantity;
    
        if ($newQty > $product->stock) {
            $this->Flash->error("Sorry, only {$product->stock} unit(s) of '{$product->product_name}' are available in stock.");
            return $this->redirect($this->referer());
        }
    
        // Check total quantity cap
        $currentTotalQty = array_sum(array_column($cart, 'quantity'));
        $newTotalQty = $currentTotalQty + $quantity;
    
        if ($newTotalQty > $maxTotalQuantity) {
            $contactUrl = $this->request->getAttribute('webroot') . 'inquiry-page';
            $contactLink = '<a href="' . $contactUrl . '" style="color:#ff914d; text-decoration:underline;">contact form</a>';
            $this->Flash->error(
                "We love big orders — but for quantities over {$maxTotalQuantity}, please reach out via email, phone, or our {$contactLink}.",
                ['escape' => false]
            );
            return $this->redirect($this->referer());
        }
    
        // Add to cart
        $cart[$productId] = [
            'product_name' => $product->product_name,
            'price' => $product->price,
            'quantity' => $newQty,
        ];
    
        $session->write('Cart', $cart);
        $this->Flash->success("Added {$quantity} × {$product->product_name} to your cart.");
        return $this->redirect($this->referer());
    }



    public function viewCart()
    {
        $cart = $this->getRequest()->getSession()->read('Cart') ?: [];
        $this->set(compact('cart'));
    }

    public function removeFromCart($id)
    {
        $cart = $this->getRequest()->getSession()->read('Cart') ?: [];
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->getRequest()->getSession()->write('Cart', $cart);
            $this->Flash->success('Product removed from cart.');
        }
        return $this->redirect(['action' => 'viewCart']);
    }

    public function updateCart()
    {
        if ($this->request->is('post')) {
            $cart = $this->getRequest()->getSession()->read('Cart') ?: [];
    
            foreach ($this->request->getData('quantity') as $id => $qty) {
                $qty = max(1, (int)$qty);
                if (isset($cart[$id])) {
                    $product = $this->Products->get($id);
                    if ($qty > $product->stock) {
                        $this->Flash->error("Only {$product->stock} of '{$product->product_name}' available. Adjusted automatically.");
                        $qty = $product->stock;
                    }
                    $cart[$id]['quantity'] = $qty;
                }
            }
    
            $this->getRequest()->getSession()->write('Cart', $cart);
            $this->Flash->success('Cart updated.');
        }
    
        return $this->redirect(['action' => 'viewCart']);
    }


    public function checkout()
    {
        $cart = $this->getRequest()->getSession()->read('Cart') ?: [];
        if (empty($cart)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['action' => 'index']);
        }

        $this->getRequest()->getSession()->delete('Cart');
        $this->Flash->success('Thank you for your purchase!');
        return $this->redirect(['action' => 'index']);
    }

    public function processCheckout()
    {
        $this->request->allowMethod(['post']);
        $data = $this->request->getData();
    
        $cart = $this->request->getSession()->read('Cart') ?? [];
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
    
        if (empty($cart)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['controller' => 'Products', 'action' => 'viewCart']);
        }
    
        switch ($data['payment_method']) {
    
            case 'credit_card':
                Stripe::setApiKey('sk_test_51SFapwL4CKKceT3ootIU3ah6PcWS1bUjppAKzOq4QhvVhXIZdAGKkB2QxokH9b0CrdTVAGNdrO5RwSxmXzOWaOSe00eScJO329');
    
                try {
                    $paymentIntent = PaymentIntent::create([
                        'amount' => intval($total * 100),
                        'currency' => 'aud',
                        'payment_method' => $data['stripePaymentMethodId'],
                        'confirmation_method' => 'manual',
                        'confirm' => true,
                    ]);
    
                    if ($paymentIntent->status === 'succeeded') {
                        $this->deductStockAfterCheckout($cart);
                        $this->Flash->success('Payment successful! Your order has been placed.');
                        $this->request->getSession()->delete('Cart');
                        return $this->redirect(['controller' => 'Products', 'action' => 'index']);
                    } else {
                        $this->Flash->error('Payment failed. Please try again.');
                    }
                } catch (\Exception $e) {
                    $this->Flash->error('Stripe error: ' . $e->getMessage());
                }
                break;
    
            case 'paypal':
                $this->deductStockAfterCheckout($cart);
                $this->Flash->success('Payment completed with PayPal. Your order has been placed.');
                $this->request->getSession()->delete('Cart');
                return $this->redirect(['controller' => 'Products', 'action' => 'index']);
                break;
    
            case 'bank_transfer':
                $this->deductStockAfterCheckout($cart);
                $this->Flash->success('Thank you! Please complete the bank transfer using the instructions provided. Your order will be confirmed once we receive the payment.');
                $this->request->getSession()->delete('Cart');
                return $this->redirect(['controller' => 'Products', 'action' => 'index']);
                break;
    
            default:
                $this->Flash->error('Invalid payment method selected.');
        }
    } 
    
    /**
     * Deduct product stock quantities after successful checkout
     *
     * @param array $cart
     * @return void
     */
    private function deductStockAfterCheckout(array $cart): void
    {
        $this->loadModel('Products');
    
        foreach ($cart as $productId => $item) {
            $quantity = (int)$item['quantity'];
    
            // Atomic update: reduces stock and increments sales
            $this->Products->updateAll(
                [
                    'stock = GREATEST(stock - ' . $quantity . ', 0)',
                    'sales = COALESCE(sales, 0) + ' . $quantity
                ],
                ['id' => $productId]
            );
        }
    }
}
