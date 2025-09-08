<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\ORM\TableRegistry;

class InquiryPageController extends AppController{

    public function index(){


        $this->viewBuilder()->setLayout('index');
        $this->Inquiries = TableRegistry::getTableLocator()->get('Inquiries');
        $inquiry = $this->Inquiries->newEmptyEntity();
        if ($this->request->is('post')) {
            $inquiry = $this->Inquiries->patchEntity($inquiry, $this->request->getData());
            if ($this->Inquiries->save($inquiry)) {
                $this->Flash->success(__('The inquiry has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The inquiry could not be saved. Please, try again.'));
        }
        $users = $this->Inquiries->Users->find('list', limit: 200)->all();
        $this->set(compact('inquiry', 'users'));
    }
}

//1
