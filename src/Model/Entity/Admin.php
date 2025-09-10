<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\Auth\DefaultPasswordHasher;

class Admin extends Entity
{
    // Fields you allow to be mass-assigned (via newEntity/patchEntity)
    protected array $_accessible = [
        'email'    => true,
        'password' => true,
        // 'created' => true, 'modified' => true, // if you patch them
    ];

    // Hide password when the entity is JSON-encoded
    protected array $_hidden = ['password'];

    // Auto-hash plain-text passwords on set
    protected function _setPassword(?string $password): ?string
    {
        return $password ? (new DefaultPasswordHasher())->hash($password) : null;
    }
}
