<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\ORM\TableRegistry;

class InquiryPageController extends AppController{

    public function index(){

        $this->viewBuilder()->setLayout('ajax');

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
        
        
        if ($this->request->is('post')){
            $recaptchaResponse = $this->request->getData('g-recaptcha-response');
            $secretKey = Configure::read('Recaptcha.SecretKey');
            $remoteIp = $this->request->clientIp();
            
            if (empty($recaptchaResponse)){
                $this->Flash->error('Please complete the reCaptcha! Or you can\'t submit the form!');
                return;
            }

            $client = new Client();
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => $remoteIp,
            ]);

            $result = $response->getJson();
            
            if (isset($result['success']) && $result['success'] === true){
                $this->Flash->success('Thanks for submission!');
                return $this->redirect(['action'=>'index']);
            } else {
                $this->Flash->error('reCaptcha is failed. Try again!');
            }
        }
        $this->set('recaptchaSiteKey', Configure::read('reCaptcha.SiteKey'));
    }
}

