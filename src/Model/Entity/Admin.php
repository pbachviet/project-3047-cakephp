<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;

class Admin extends Entity
{
    protected array $_accessible = [
        'first_name' => true,
        'last_name'  => true,
        'email'      => true,
        'password'   => true,
        'role'       => true,
        'is_active'  => true,
        'created'    => true,
        'modified'   => true,
        'last_login' => true,

        'reset_token' => true,
        'reset_token_expires' => true,
    ];


    protected array $_hidden = [
        'password',
        'reset_token',
    ];

    
    protected function _setPassword(?string $password): ?string
    {
        return $password ? (new DefaultPasswordHasher())->hash($password) : null;
    }
}
