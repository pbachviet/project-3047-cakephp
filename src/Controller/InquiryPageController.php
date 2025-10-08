<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\ORM\TableRegistry;
use Cake\Mailer\Mailer;
use Cake\Mailer\Exception\MissingEmailException;

class InquiryPageController extends AppController
{
    protected $Inquiries;

    public function index()
    {
        // Use a variable name matching the view
        $recaptchaSiteKey = Configure::read('Recaptcha.site_key');
        $secretKey = Configure::read('Recaptcha.secret_key');

        $this->viewBuilder()->setLayout('default');
        $this->Inquiries = TableRegistry::getTableLocator()->get('Inquiries');
        $inquiry = $this->Inquiries->newEmptyEntity();

        // CakePHP 5: use named argument instead of array for limit
        $users = $this->Inquiries->Users->find('list', limit: 200)->all();
        $this->set(compact('inquiry', 'users', 'recaptchaSiteKey'));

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
                try {
                    $mailer = new Mailer('default');
                    $mailer->viewBuilder()->setTemplate('inquiry_confirmation'); // email template
                    $mailer->setEmailFormat('html')
                           ->setFrom(['saltyandbold@u25s2201.iedev.org' => 'Salty & Bold'])
                           ->setTo($inquiry->email)
                           ->setSubject('Thank you for contacting us!')
                           ->setViewVars(['name' => $inquiry->user_name])
                           ->deliver();

                    $this->Flash->success(__('Your inquiry has been saved. A confirmation email has been sent.'));
                } catch (MissingEmailException $e) {
                    $this->Flash->error(__('Email could not be sent. Please try again later.'));
                }

                return $this->redirect(['action' => 'index']);
            }
        }
    }
}