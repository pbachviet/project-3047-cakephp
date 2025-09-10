<?php

declare(strict_types=1);

namespace App\Controller;

/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Products->find()
            ->contain(['Categories']);
        $products = $this->paginate($query);

        $this->set(compact('products'));
    }

    /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $product = $this->Products->get($id, contain: ['Categories']);
        $this->set(compact('product'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $product = $this->Products->newEmptyEntity();
        if ($this->request->is('post')) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            $file = $this->request->getData('product_picture');   // UploadedFile 对象
            if ($file && $file->getError() === UPLOAD_ERR_OK) {
                $ext     = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
                $newName = uniqid('img_') . '.' . $ext;      // 唯一文件名
                $target  = WWW_ROOT . 'img' . DS . 'uploads' . DS . $newName;

                // 目录不存在就创建
                if (!file_exists(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                $file->moveTo($target);                      // 移动文件
                $product->image_url = 'uploads/' . $newName;       // 存相对路径到字段
            }
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $categories = $this->Products->Categories->find('list', limit: 200)->all();
        $this->set(compact('product', 'categories'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $product = $this->Products->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product, $this->request->getData());

            $file = $this->request->getData('product_picture');   // UploadedFile 对象
            if ($file && $file->getError() === UPLOAD_ERR_OK) {
                $ext     = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
                $newName = uniqid('img_') . '.' . $ext;      // 唯一文件名
                $target  = WWW_ROOT . 'img' . DS . 'uploads' . DS . $newName;

                // 目录不存在就创建
                if (!file_exists(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                $file->moveTo($target);                      // 移动文件
                $product->image_url = 'uploads/' . $newName;       // 存相对路径到字段
            }
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $categories = $this->Products->Categories->find('list', limit: 200)->all();
        $this->set(compact('product', 'categories'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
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

