<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;


class Admin extends Entity
{
    // Fields you allow to be mass-assigned (via newEntity/patchEntity)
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
    ];

    // Hide password when the entity is JSON-encoded
    protected array $_hidden = ['password'];

    // Auto-hash plain-text passwords on set
    protected function _setPassword(?string $password): ?string
    {
        return $password ? (new DefaultPasswordHasher())->hash($password) : null;
    }
}
