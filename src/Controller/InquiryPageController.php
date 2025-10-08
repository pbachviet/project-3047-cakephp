<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\ORM\TableRegistry;
use Cake\Mailer\Mailer;

class InquiryPageController extends AppController
{
    // Declare the property
    protected $Inquiries;

    public function index()
    {
        $siteKey   = Configure::read('Recaptcha.site_key');
        $secretKey = Configure::read('Recaptcha.secret_key');

        $this->viewBuilder()->setLayout('default');

        // Assign table to the declared property
        $this->Inquiries = TableRegistry::getTableLocator()->get('Inquiries');
        $inquiry = $this->Inquiries->newEmptyEntity();
        
        $users = $this->Inquiries->Users->find('list', limit: 200)->all();
        $this->set(compact('inquiry', 'users'));

        $this->set('recaptchaSiteKey', $siteKey);

        if ($this->request->is('post')) {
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

            $inquiry = $this->Inquiries->patchEntity($inquiry, $this->request->getData());

            if ($this->Inquiries->save($inquiry)) {

                $userMailer = new \Cake\Mailer\Mailer('default');
                $userMailer->setFrom([env('EMAIL_FROM') => 'Snack & Bold'])
                        ->setTo($inquiry->email)
                        ->setSubject('Thank you for contacting us!')
                        ->setEmailFormat('html')
                        ->setViewVars([
                            'name' => $inquiry->user_name
                        ]);

                $userMailer->viewBuilder()->setTemplate('inquiry_confirmation');
                $userMailer->deliver();

                $this->Flash->success(__('Your inquiry has been saved. A confirmation email has been sent.'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The inquiry could not be saved. Please, try again.'));
            }
        }
    }
}