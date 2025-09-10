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

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/5/en/controllers/pages-controller.html
 */

class ProductsController extends AppController
{
    /** Primary model for this controller (replaces loadModel in v5) */
    protected string $modelClass = 'Products';

    public function initialize(): void
    {
        parent::initialize();

        // Extra tables: use fetchTable() in v5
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

        // fetchTable instead of loadModel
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


    public function addToCart($id = null)
    {
        $product = $this->Products->get($id);
        $cart = $this->getRequest()->getSession()->read('Cart') ?: [];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id] = [
                'product_name' => $product->product_name,
                'price' => $product->price,
                'quantity' => 1,
                'image_url' => $product->image_url
            ];
        }

        $this->getRequest()->getSession()->write('Cart', $cart);
        $this->Flash->success($product->product_name . ' added to cart.');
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
                if (isset($cart[$id])) {
                    $cart[$id]['quantity'] = max(1, (int)$qty);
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

        // Example: just clear the cart after "checkout"
        $this->getRequest()->getSession()->delete('Cart');
        $this->Flash->success('Thank you for your purchase!');
        return $this->redirect(['action' => 'index']);
    }

}
