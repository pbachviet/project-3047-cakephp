<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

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
        $this->set(compact('cart'));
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

    // Checkout (clear cart)
    public function checkout()
    {
        $cart = $this->request->getSession()->read('Cart') ?? [];
        if (empty($cart)) {
            $this->Flash->error(__('Your cart is empty'));
            return $this->redirect(['action' => 'index']);
        }

        // Here you could save order to database later
        $this->request->getSession()->delete('Cart');
        $this->Flash->success(__('Thank you for your purchase!'));
        return $this->redirect(['controller' => 'Products', 'action' => 'index']);
    }
}
