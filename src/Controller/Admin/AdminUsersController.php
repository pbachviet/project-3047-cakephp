<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Cake\Mailer\Mailer;
use Cake\Utility\Security;
use Cake\I18n\DateTime;
use Cake\Http\Exception\ForbiddenException;
use Cake\Routing\Router;

class AdminUsersController extends AppController
{
    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->viewBuilder()->setLayout('admin');

        // Allow unauthenticated access for reset requests
        $this->Authentication->allowUnauthenticated(['requestReset', 'forgotPasswordRequest', 'reset']);
    }

    private function requireOwner(): void
    {
        $me = $this->request->getAttribute('identity');
        if (!$me || ($me->role ?? '') !== 'owner') {
            throw new ForbiddenException('Only Owners can manage users.');
        }
    }

    private function rolesList(): array
    {
        return ['owner' => 'Owner', 'manager' => 'Manager'];
    }

    // -------------------------
    // Admin CRUD
    // -------------------------
    public function index()
    {
        $this->requireOwner();
        $Admins = $this->fetchTable('Admin');
        $this->paginate = ['limit' => 10, 'order' => ['created' => 'DESC']];
        $admins = $this->paginate(
            $Admins->find()->select(['id','first_name','last_name','email','role','created','modified'])
        );
        $this->set(compact('admins'));
    }

    // -------------------------
    // Password Reset Flows
    // -------------------------
    public function requestReset()
    {
        $this->viewBuilder()->setLayout('admin_login');
    
        if ($this->request->is('post')) {
            $email = trim((string)$this->request->getData('email'));
            $Admins = $this->fetchTable('Admin');
            $user = $Admins->find()->where(['email' => $email])->first();
    
            if (!$user) {
                $this->Flash->success('If the email exists, a reset link has been sent.'); 
                return $this->redirect(['action' => 'login']);
            }
    
            $token = Security::hash(Security::randomString() . microtime(), 'sha256', true);
            $user->set('reset_token', $token);
            $user->set('reset_token_expires', DateTime::now()->addHours(1));
    
            if ($Admins->save($user)) {
                $link = Router::url(
                    ['prefix' => 'Admin', 'controller' => 'AdminUsers', 'action' => 'reset', $token],
                    true
                );
    
                try {
                    $mailer = new Mailer('default');
                    $mailer->setFrom(['saltyandbold@u25s2201.iedev.org' => 'Admin Portal'])
                           ->setTo($user->email)
                           ->setSubject('Password Reset Request')
                           ->deliver(
                                "Hello {$user->first_name},\n\n" .
                                "A password reset has been requested for your account.\n\n" .
                                "Use this link (valid for 1 hour):\n" . $link .
                                "\n\nIf you did not request this, you can ignore this email."
                           );
                    $this->Flash->success('Reset link sent to your email.');
                } catch (\Exception $e) {
                    $this->Flash->error('Unable to send email: ' . $e->getMessage());
                }
            } else {
                $this->Flash->error('Could not generate reset link. Please try again.');
            }
    
            return $this->redirect(['action' => 'login']);
        }
    }


    public function reset(?string $token = null)
    {
        $this->viewBuilder()->setLayout('admin_login');
        $Admins = $this->fetchTable('Admin');
    
        $user = $Admins->find()
            ->where(['reset_token' => $token])
            ->where(['reset_token_expires >=' => DateTime::now()])
            ->first();
    
        if (!$user) {
            $this->Flash->error('Invalid or expired reset link.');
            return $this->redirect(['action' => 'requestReset']);
        }
    
        $fieldErrors = [];
    
        if ($this->request->is(['post', 'put'])) {
            $pwd = (string)$this->request->getData('password');
            $cfm = (string)$this->request->getData('confirm_password');
    
            // Password validation
            $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/';
            if (!preg_match($pattern, $pwd)) {
                $fieldErrors['password'] = 'Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.';
            }
    
            if ($pwd !== $cfm) {
                $fieldErrors['confirm_password'] = 'Passwords do not match.';
            }
    
            if (empty($fieldErrors)) {
                $user->set('password', $pwd); // Entity handles hashing
                $user->set('reset_token', null);
                $user->set('reset_token_expires', null);
    
                if ($Admins->save($user)) {
                    $this->Flash->success('Password has been reset. You may now log in.');
                    return $this->redirect(['prefix' => 'Admin', 'controller' => 'Admin', 'action' => 'login']);
                } else {
                    $fieldErrors['save'] = 'Failed to reset password. Please try again.';
                    debug($user->getErrors());
                }
            }
        }
    
        $this->set(compact('user', 'fieldErrors'));
        $this->render('password');
    }


    // -------------------------
    // Admin sends reset link
    // -------------------------
    public function sendResetLink($id = null)
    {
        $this->requireOwner();
        $this->request->allowMethod(['post']);

        $Admins = $this->fetchTable('Admin');
        $user = $Admins->get((int)$id);

        if ($user) {
            $token = Security::hash(Security::randomString() . microtime(), 'sha256', true);
            $user->reset_token = $token;
            $user->reset_token_expires = DateTime::now()->addHours(1);
            $Admins->save($user);

            $link = Router::url(
                ['prefix' => 'Admin', 'controller' => 'AdminUsers', 'action' => 'reset', $token], true
            );

            $mailer = new Mailer('default');
            $mailer->setFrom(['saltyandbold@u25s2201.iedev.org' => 'Admin Portal'])
                   ->setTo($user->email)
                   ->setSubject('Password Reset Request')
                   ->deliver(
                        "Hello {$user->first_name},\n\n" .
                        "An admin has requested a password reset for your account.\n\n" .
                        "Use this link (valid for 1 hour):\n" . $link .
                        "\n\nIgnore if you did not expect this."
                   );

            $this->Flash->success('Reset link sent to ' . $user->email);
        } else {
            $this->Flash->error('User not found.');
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function forgotPasswordRequest()
    {
        if ($this->request->is('post')) {
            $email = $this->request->getData('email');
    
            if (!$email) {
                $this->Flash->error('Please enter your email.');
                return;
            }
    
            $Admins = $this->fetchTable('Admin');
            $user = $Admins->find()
                           ->where(['email' => $email])
                           ->first();
    
            if (!$user) {
                $this->Flash->error('No account found with that email.');
                return;
            }
    
            // Generate a secure token
            $token = Security::hash(Security::randomString() . microtime(), 'sha256', true);
            $user->reset_token = $token;
            $user->reset_token_expires = DateTime::now()->addHours(1);
    
            if (!$Admins->save($user)) {
                $this->Flash->error('Could not generate reset link. Please try again.');
                return;
            }
    
            // Generate the reset link
            $link = Router::url(
                [
                    'prefix' => 'Admin',
                    'controller' => 'AdminUsers',
                    'action' => 'reset',
                    $token
                ],
                true
            );
    
            // Send the email
            try {
                $mailer = new Mailer('default');
                $mailer->setFrom(['saltyandbold@u25s2201.iedev.org' => 'Admin Portal'])
                       ->setTo($user->email)
                       ->setSubject('Password Reset Request')
                       ->deliver(
                            "Hello {$user->first_name},\n\n" .
                            "A password reset has been requested for your account.\n\n" .
                            "Use this link (valid for 1 hour):\n" . $link .
                            "\n\nIf you did not request this, you can safely ignore this email."
                       );
    
                $this->Flash->success('Reset link sent to ' . $user->email);
            } catch (\Exception $e) {
                $this->Flash->error('Unable to send email: ' . $e->getMessage());
            }
    
            return $this->redirect(['action' => 'login']);
        }
    }
   
    public function edit(?int $id = null)
    {
        $this->requireOwner();
        $Admins = $this->fetchTable('Admin');
    
        if (!$id) {
            $this->Flash->error('Invalid user ID.');
            return $this->redirect(['action' => 'index']);
        }
    
        $user = $Admins->get($id);
    
        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();
    
            // Optional: prevent changing role of the only owner
            if ($user->role === 'owner' && $data['role'] !== 'owner') {
                $ownerCount = $Admins->find()->where(['role' => 'owner'])->count();
                if ($ownerCount <= 1) {
                    $this->Flash->error('Cannot change role of the only owner.');
                    return $this->redirect(['action' => 'index']);
                }
            }
    
            $Admins->patchEntity($user, $data);
    
            if ($Admins->save($user)) {
                $this->Flash->success('User updated successfully.');
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error('Failed to update user. Please check for errors.');
            }
        }
    
        $roles = $this->rolesList();
        $this->set(compact('user', 'roles'));
    }
    
    public function delete(?int $id = null)
    {
        $this->requireOwner();
        $this->request->allowMethod(['post', 'delete']);
    
        if (!$id) {
            $this->Flash->error('Invalid user ID.');
            return $this->redirect(['action' => 'index']);
        }
    
        $Admins = $this->fetchTable('Admin');
        $user = $Admins->get($id);
    
        if ($user->role === 'owner') {
            $ownerCount = $Admins->find()->where(['role' => 'owner'])->count();
            if ($ownerCount <= 1) {
                $this->Flash->error('Cannot delete the only owner.');
                return $this->redirect(['action' => 'index']);
            }
        }
    
        if ($Admins->delete($user)) {
            $this->Flash->success('User deleted successfully.');
        } else {
            $this->Flash->error('Failed to delete user.');
        }
    
        return $this->redirect(['action' => 'index']);
    }

}
