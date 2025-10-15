<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;
use Laminas\Diactoros\UploadedFile;

class ContentBlocksController extends AppController
{
    /**
     * @var \App\Model\Table\ContentBlocksTable
     */
    protected $ContentBlocks;

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
        $this->ContentBlocks = $this->fetchTable('ContentBlocks.ContentBlocks');
        
        $this->viewBuilder()->setLayout('admin');
    }

    // Only admin can access
    public function isAuthorized($user)
    {
        return !empty($user['role']) && $user['role'] === 'admin';
    }

    public function index()
    {
        $blocks = $this->ContentBlocks->find('all')->toArray();

        $block = null;
        $blockId = $this->request->getQuery('id');
        if ($blockId) {
            $block = $this->ContentBlocks->get($blockId);
        }

        $this->set(compact('blocks', 'block'));
    }

    public function edit($id = null)
    {
        if (!$id) {
            $this->Flash->error(__('No block selected.'));
            return $this->redirect(['action' => 'index']);
        }

        $block = $this->ContentBlocks->get($id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();
            $file = $this->request->getData('value');
            $uploadDir = WWW_ROOT . 'img' . DS . 'content_blocks' . DS;

            // Ensure upload directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            // Handle image blocks
            if (!empty($data['type']) && $data['type'] === 'image' && $file instanceof UploadedFile) {
                if ($file->getError() === UPLOAD_ERR_OK) {
                    // Delete old image if exists
                    if (!empty($block->value) && file_exists(WWW_ROOT . 'img' . DS . $block->value)) {
                        unlink(WWW_ROOT . 'img' . DS . $block->value);
                    }

                    // Sanitize and store the new image
                    $safeName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientFilename());
                    $filename = 'content_blocks/' . time() . '_' . $safeName;
                    $file->moveTo($uploadDir . time() . '_' . $safeName);

                    $data['value'] = $filename; 
                } else {
                    unset($data['value']);
                }
            } elseif (!empty($data['type']) && $data['type'] === 'image') {
                unset($data['value']);
            }

            // Patch and save the block
            $block = $this->ContentBlocks->patchEntity($block, $data);
            if ($this->ContentBlocks->save($block)) {
                $this->Flash->success(__('Content block updated successfully.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('Unable to update content block. Please try again.'));
        }

        $this->set(compact('block'));
    }

     
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        if (!$id) {
            $this->Flash->error(__('No block selected.'));
            return $this->redirect(['action' => 'index']);
        }

        $block = $this->ContentBlocks->get($id);

        // Delete associated image if exists
        if ($block->type === 'image' && !empty($block->value) && file_exists(WWW_ROOT . $block->value)) {
            unlink(WWW_ROOT . $block->value);
        }

        if ($this->ContentBlocks->delete($block)) {
            $this->Flash->success(__('The content block has been deleted.'));
        } else {
            $this->Flash->error(__('Unable to delete the content block.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
