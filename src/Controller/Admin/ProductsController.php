<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController as BaseAppController;

/**
 * Admin\Products Controller
 *
 * @property \App\Model\Table\ProductsTable   $Products
 * @property \App\Model\Table\CategoriesTable $Categories
 */
class ProductsController extends BaseAppController
{
    /** Primary model for this controller (replaces loadModel in v5) */
    protected string $modelClass = 'Products';

    public function initialize(): void
    {
        parent::initialize();

        // Extra tables: use fetchTable() in v5
        $this->Categories = $this->fetchTable('Categories');
    }

    /** /admin/products */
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
}
