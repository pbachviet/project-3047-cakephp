<?php
declare(strict_types=1);

namespace App\Controller\Admin;


use Cake\Event\EventInterface; 
/**
 * Admin Controller
 *
 * @property \App\Model\Table\AdminTable $Admin
 */
class AdminController extends AppController
{
  
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->set('user', $this->request->getAttribute('identity'));
        $productsCount  = $this->fetchTable('Products')->find()->count();
        $inquiriesCount = $this->fetchTable('Inquiries')->find()->count();

        $this->set(compact('productsCount', 'inquiriesCount'));

    }

    /**
     * View method
     *
     * @param string|null $id Admin id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $admin = $this->Admin->get($id, contain: []);
        $this->set(compact('admin'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $admin = $this->Admin->newEmptyEntity();
        if ($this->request->is('post')) {
            $admin = $this->Admin->patchEntity($admin, $this->request->getData());
            if ($this->Admin->save($admin)) {
                $this->Flash->success(__('The admin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The admin could not be saved. Please, try again.'));
        }
        $this->set(compact('admin'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Admin id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $admin = $this->Admin->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $admin = $this->Admin->patchEntity($admin, $this->request->getData());
            if ($this->Admin->save($admin)) {
                $this->Flash->success(__('The admin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The admin could not be saved. Please, try again.'));
        }
        $this->set(compact('admin'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Admin id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $admin = $this->Admin->get($id);
        if ($this->Admin->delete($admin)) {
            $this->Flash->success(__('The admin has been deleted.'));
        } else {
            $this->Flash->error(__('The admin could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        // Allow unauthenticated access only to login
        $this->Authentication->addUnauthenticatedActions(['login']);
    }

    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            // Always redirect admins to /admin
            return $this->redirect([
                'prefix' => 'Admin',
                'controller' => 'Admin',
                'action' => 'index'
            ]);
        }

        if ($this->request->is('post') && (!$result || !$result->isValid())) {
            $this->Flash->error('Invalid email or password');
        }
    }

    public function forgotPassword()
    {
        $admins = $this->fetchTable('Admin');

        if ($this->request->is('post')) {
            $email = trim((string)$this->request->getData('email'));
            $admin = $admins->find()->where(['email' => $email])->first();

            // Always show the same success message to avoid email enumeration
            $genericMsg = __('If that email exists in our system, a reset link has been sent.');

            if (!$admin) {
                $this->Flash->success($genericMsg);
                return $this->redirect(['action' => 'login']);
            }

            // Create token + timestamp (valid 60 mins)
            $token = bin2hex(random_bytes(32));
            $admin->reset_token   = $token;
            $admin->token_created = date('Y-m-d H:i:s');

            if ($admins->save($admin)) {
                $resetLink = Router::url([
                    'prefix'     => 'Admin',
                    'controller' => 'Admin',
                    'action'     => 'resetPassword',
                    $token
                ], true);

                $this->Flash->success($genericMsg . ' ' . __('Reset link: {0}', $resetLink));
                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error(__('Could not create a reset link. Please try again.'));
        }
    }

    public function resetPassword(?string $token = null)
    {
        $admins = $this->fetchTable('Admin');

        if (!$token) {
            $this->Flash->error(__('Invalid or expired reset link.'));
            return $this->redirect(['action' => 'login']);
        }

        // Token valid for 60 minutes
        $admin = $admins->find()
            ->where(['reset_token' => $token])
            ->first();

        $isValid = false;
        if ($admin && $admin->token_created) {
            $created = strtotime((string)$admin->token_created);
            $isValid = (time() - $created) <= (60 * 60);
        }

        if (!$admin || !$isValid) {
            $this->Flash->error(__('Invalid or expired reset link.'));
            return $this->redirect(['action' => 'forgotPassword']);
        }

        if ($this->request->is(['post', 'put', 'patch'])) {
            $password = (string)$this->request->getData('password');
            $confirm  = (string)$this->request->getData('confirm_password');

            if (strlen($password) < 8) {
                $this->Flash->error(__('Password must be at least 8 characters.'));
                return null;
            }
            if ($password !== $confirm) {
                $this->Flash->error(__('Passwords do not match.'));
                return null;
            }

            // Hash and save
            $hasher             = new DefaultPasswordHasher();
            $admin->password    = $hasher->hash($password);
            $admin->reset_token = null;
            $admin->token_created = null;

            if ($admins->save($admin)) {
                $this->Flash->success(__('Your password has been reset. You can now log in.'));
                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error(__('Unable to reset password. Please try again.'));
        }

        $this->set(compact('admin'));
    }

    public function register()
    {
        $admins = $this->fetchTable('Admin'); // your `admin` table
        $admin  = $admins->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Basic validations
            $email    = trim((string)($data['email'] ?? ''));
            $password = (string)($data['password'] ?? '');
            $confirm  = (string)($data['confirm_password'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->Flash->error(__('Please enter a valid email address.'));
                $this->set(compact('admin')); return;
            }
            if (strlen($password) < 8) {
                $this->Flash->error(__('Password must be at least 8 characters.'));
                $this->set(compact('admin')); return;
            }
            if ($password !== $confirm) {
                $this->Flash->error(__('Passwords do not match.'));
                $this->set(compact('admin')); return;
            }

            // Unique email check
            $exists = $admins->find()->where(['email' => $email])->count() > 0;
            if ($exists) {
                $this->Flash->error(__('That email is already registered.'));
                $this->set(compact('admin')); return;
            }

            // Create record
            $hasher          = new DefaultPasswordHasher();
            $admin->email    = $email;
            $admin->password = $hasher->hash($password);

            if ($admins->save($admin)) {
                $this->Flash->success(__('Account created. You can now log in.'));
                return $this->redirect(['prefix' => 'Admin', 'controller' => 'Admin', 'action' => 'login']);
            }

            $this->Flash->error(__('Could not create the account. Please try again.'));
        }

        $this->set(compact('admin'));
    }

    public function logout()
    {
        $result = $this->Authentication->getResult();
        if ($result && $result->isValid()) {
            $this->Authentication->logout();
        }
        return $this->redirect('/admin/login');
    }

}
