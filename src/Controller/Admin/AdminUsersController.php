<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
use Authentication\PasswordHasher\DefaultPasswordHasher;

class AdminUsersController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        // Logged-in only; layout is admin
        $this->viewBuilder()->setLayout('admin');
        $this->requireOwner();
    }

    private function requireOwner(): void
    {
        $me = $this->request->getAttribute('identity');
        if (!$me || ($me->role ?? 'manager') !== 'owner') {
            throw new ForbiddenException('Only Owners can manage users.');
        }
    }

    public function index()
    {
        $Admins = $this->fetchTable('Admin');

        $query = $Admins->find()
            ->select(['id','first_name','last_name','email','created','modified'])
            ->orderBy(['created' => 'DESC']);

        $this->paginate = ['limit' => 10, 'order' => ['created' => 'DESC']];
        $admins = $this->paginate($query);

        $this->set(compact('admins'));
    }

    public function add()
    {
        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->newEmptyEntity();

        if ($this->request->is('post')) {
            $admin = $Admins->patchEntity($admin, $this->request->getData());
            if ($Admins->save($admin)) {
                $this->Flash->success('User created.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not create user. Please fix the errors.');
        }
        $this->set(compact('admin'));
    }

    public function edit($id = null)
    {
        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->get((int)$id);

        if ($this->request->is(['post','patch','put'])) {
            $data = $this->request->getData();
            if (empty($data['password'])) unset($data['password']); // keep old password
            $admin = $Admins->patchEntity($admin, $data);
            if ($Admins->save($admin)) {
                $this->Flash->success('User updated.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update user.');
        }
        $this->set(compact('admin'));
    }

    // change password only
    public function password($id = null)
    {
        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->get((int)$id);

        if ($this->request->is(['post','patch','put'])) {
            $pwd = (string)($this->request->getData('password') ?? '');
            $cfm = (string)($this->request->getData('confirm_password') ?? '');

            if (strlen($pwd) < 8) {
                $this->Flash->error('Password must be at least 8 characters.');
            } elseif ($pwd !== $cfm) {
                $this->Flash->error('Passwords do not match.');
            } else {
                $admin->password = (new DefaultPasswordHasher())->hash($pwd);
                if ($Admins->save($admin)) {
                    $this->Flash->success('Password updated.');
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error('Could not update password.');
            }
        }
        $this->set(compact('admin'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post','delete']);

        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->get((int)$id);

        // prevent deleting yourself
        $me = $this->request->getAttribute('identity');
        if ($me && (int)$me->id === (int)$admin->id) {
            $this->Flash->error('You cannot delete your own account.');
            return $this->redirect(['action' => 'index']);
        }

        if ($Admins->delete($admin)) {
            $this->Flash->success('User deleted.');
        } else {
            $this->Flash->error('Could not delete user.');
        }
        return $this->redirect(['action' => 'index']);
    }
}
