<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\ORM\TableRegistry;

class InquiryPageController extends AppController
{
    public function index()
    {
        // Load keys once at the top
        $siteKey   = Configure::read('Recaptcha.site_key');
        $secretKey = Configure::read('Recaptcha.secret_key');


        // Set layout
        $this->viewBuilder()->setLayout('default');

        // Load model
        $this->Inquiries = TableRegistry::getTableLocator()->get('Inquiries');
        $inquiry = $this->Inquiries->newEmptyEntity();

        if ($this->request->is('post')) {
            // --- Verify reCAPTCHA first ---
            $recaptchaResponse = $this->request->getData('g-recaptcha-response');
            $remoteIp = $this->request->clientIp();

            if (empty($recaptchaResponse)) {
                $this->Flash->error('Please complete the reCAPTCHA before submitting.');
                return;
            }

            $client = new Client();
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => $secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => $remoteIp,
            ]);

            $result = $response->getJson();

            if (empty($result['success']) || $result['success'] !== true) {
                $this->Flash->error('reCAPTCHA verification failed. Please try again!');
                return;
            }

            // --- If reCAPTCHA passes, save inquiry ---
            $inquiry = $this->Inquiries->patchEntity($inquiry, $this->request->getData());

            if ($this->Inquiries->save($inquiry)) {
                $this->Flash->success(__('The inquiry has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The inquiry could not be saved. Please, try again.'));
            }
        }

        // If you don’t actually need users list, you can remove this
        $users = $this->Inquiries->Users->find('list', limit: 200)->all();
        $this->set(compact('inquiry', 'users'));

        // Pass site key to view
        $this->set('recaptchaSiteKey', $siteKey);
    }
}
