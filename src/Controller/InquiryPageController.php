<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\ORM\TableRegistry;

class InquiryPageController extends AppController{

    public function index(){

        $this->viewBuilder()->setLayout('ajax');

        if ($this->request->is('post')){
            $recaptchaResponse = $this->request->getData('g-recaptcha-response');
            $secretKey = Configure::read('Recaptcha.secretKey');

            if (empty($recaptchaResponse)){
                $this->Flash->error('Please complete the reCaptcha! Or you can\'t submit the form, idiot!');
                return;
            }

            $client = new Client();
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => $this->request->clientIp(),
            ]);

            $result = $response->getJson();

            if ($result['success']){
                $this->Flash->success('Thanks for submission!');
            } else {
                $this->Flash->error('reCaptcha is failed: Cause You suck!');
            }
        }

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

