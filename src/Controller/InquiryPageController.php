<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Client;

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
    }
}

