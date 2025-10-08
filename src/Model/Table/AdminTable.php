<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\RulesChecker;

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

    public function validationDefault(Validator $v): Validator
    {
        $v->email('email')->requirePresence('email', 'create')->notEmptyString('email');
        $v->scalar('first_name')->maxLength('first_name', 80);
        $v->scalar('last_name')->maxLength('last_name', 80);
        $v->scalar('role')->inList('role', ['owner','manager']);
        $v->minLength('password', 8, 'Min 8 characters.')->allowEmptyString('password', null, 'update');
        return $v;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email'], 'Email already exists.'));
        return $rules;
    }
}
