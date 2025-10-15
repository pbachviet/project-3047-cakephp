<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\I18n\FrozenTime;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;

class ProductsController extends AppController
{
    /** Primary model for this controller */
    protected string $modelClass = 'Products';

    public function index()
    {
        $showArchived = $this->request->getQuery('archived') === '1';

        $query = $this->Products->find()
            ->contain(['Categories'])
            ->where(
                $showArchived
                    ? ['Products.archived_at IS NOT' => null]   // show archived only
                    : ['Products.archived_at IS' => null]        // show active only
            )
            // change 'created_at' to your real column if needed (e.g., 'created')
            ->order(['Products.created_at' => 'DESC']);

        $products = $this->paginate($query);
        $this->set(compact('products', 'showArchived'));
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

        $categories = $this->fetchTable('Categories')->find('list', limit: 200)->all();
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

        $categories = $this->fetchTable('Categories')->find('list', limit: 200)->all();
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

    public function archive($id = null)
    {
        $this->request->allowMethod(['post', 'patch', 'put']);
        $product = $this->Products->get($id, options: ['includeArchived' => true]);
        if ($product->archived_at) {
            $this->Flash->warning('Product is already archived.');
            return $this->redirect($this->referer(['action' => 'index'], true));
        }
        $product->archived_at = FrozenTime::now();
        if ($this->Products->save($product)) {
            $this->Flash->success('Product archived.');
        } else {
            $this->Flash->error('Could not archive product.');
        }
        return $this->redirect(['action' => 'index']);
    }

    public function unarchive($id = null)
    {
        $this->request->allowMethod(['post', 'patch', 'put']);
        $product = $this->Products->get($id, options: ['includeArchived' => true]);
        if (!$product->archived_at) {
            $this->Flash->warning('Product is not archived.');
            return $this->redirect($this->referer(['action' => 'index'], true));
        }
        $product->archived_at = null;
        if ($this->Products->save($product)) {
            $this->Flash->success('Product restored.');
        } else {
            $this->Flash->error('Could not restore product.');
        }
        return $this->redirect(['action' => 'index', '?' => ['archived' => '1']]);
    }
}
