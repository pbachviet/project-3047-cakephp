<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class AdminTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // Your real DB table is singular `admin`
        $this->setTable('admin');
        $this->setPrimaryKey('id');
        $this->setEntityClass(\App\Model\Entity\Admin::class);
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->email('email', false, 'Please enter a valid email.')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password');

        return $validator;
    }
}
