<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Admin\AppController;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;

class AdminUsersController extends AppController
{
    /**
     * Apply admin layout and restrict access to Owners.
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->viewBuilder()->setLayout('admin');
        $this->requireOwner(); // comment this if you want managers to access as well
    }

    /**
     * Only allow users with role=owner to manage users.
     */
    private function requireOwner(): void
    {
        $me = $this->request->getAttribute('identity');
        if (!$me || ($me->role ?? 'manager') !== 'owner') {
            throw new ForbiddenException('Only Owners can manage users.');
        }
    }

    /**
     * Helper: role options for selects.
     */
    private function rolesList(): array
    {
        // Adjust/extend if you add more roles later
        return ['owner' => 'Owner', 'manager' => 'Manager'];
    }

    /**
     * GET /admin/users
     * List users with pagination.
     */
    public function index()
    {
        $Admins = $this->fetchTable('Admin');

        $this->paginate = [
            'limit' => 10,
            'order' => ['created' => 'DESC'],
        ];

        $admins = $this->paginate(
            $Admins->find()
                ->select(['id', 'first_name', 'last_name', 'email', 'role', 'created', 'modified'])
        );

        $this->set(compact('admins'));
    }

    /**
     * GET|POST /admin/users/add
     * Create a new user (password required).
     */
    public function add()
    {
        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->newEmptyEntity();
        $roles  = $this->rolesList();

        if ($this->request->is('post')) {
            $admin = $Admins->patchEntity($admin, $this->request->getData());
            if ($Admins->save($admin)) {
                $this->Flash->success('User created.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not create user. Please fix the errors.');
        }

        $this->set(compact('admin', 'roles'));
        $this->render('form'); // reuse the same form for add & edit
    }

    /**
     * GET|POST /admin/users/edit/{id}
     * Edit basic info; keep existing password if left blank.
     */
    public function edit($id = null)
    {
        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->get((int)$id);
        $roles  = $this->rolesList();

        if ($this->request->is(['post', 'patch', 'put'])) {
            $data = $this->request->getData();

            // If password is empty, don't overwrite it
            if (empty($data['password'])) {
                unset($data['password']);
            }

            $admin = $Admins->patchEntity($admin, $data);

            if ($Admins->save($admin)) {
                $this->Flash->success('User updated.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update user.');
        }

        $this->set(compact('admin', 'roles'));
        $this->render('form');
    }

    /**
     * GET|POST /admin/users/password/{id}
     * Change password only (with confirmation).
     */
    public function password($id = null)
    {
        $Admins = $this->fetchTable('Admin');
        $admin  = $Admins->get((int)$id);

        if ($this->request->is(['post', 'patch', 'put'])) {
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

    /**
     * POST /admin/users/delete/{id}
     * Delete user (cannot delete yourself).
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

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
