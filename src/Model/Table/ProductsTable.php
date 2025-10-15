<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class ProductsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('products');
        $this->setDisplayField('product_name');
        $this->setPrimaryKey('product_id');

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'joinType'   => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('category_id')
            ->notEmptyString('category_id');

        $validator
            ->scalar('product_name')
            ->maxLength('product_name', 150)
            ->requirePresence('product_name', 'create')
            ->notEmptyString('product_name');

        $validator
            ->scalar('description')
            ->maxLength('description', 255)
            ->allowEmptyString('description');

        $validator
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->lessThanOrEqual('price', 999999.99)
            ->greaterThanOrEqual('price', 0.01)
            ->notEmptyString('price');

        $validator
            ->allowEmptyFile('product_picture')
            ->add('product_picture', 'mimeType', [
                'rule' => ['mimeType', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']],
                'message' => 'please upload valid image (jpeg, png, gif, webp)',
            ])
            ->add('product_picture', 'fileSize', [
                'rule' => ['fileSize', '<=', '2MB'],
                'message' => 'please upload file size <= 2 MB',
            ]);

        $validator
            ->scalar('image_url')
            ->maxLength('image_url', 255)
            ->allowEmptyString('image_url');

        $validator
            ->integer('sales')
            ->allowEmptyString('sales');

        $validator
            ->integer('stock')
            ->requirePresence('stock', 'create')
            ->greaterThanOrEqual('stock', 0, 'Stock cannot be negative')
            ->notEmptyString('stock');

        $validator
            ->dateTime('created_at')
            ->allowEmptyDateTime('created_at');

        $validator
            ->dateTime('archived_at')
            ->allowEmptyDateTime('archived_at');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['category_id'], 'Categories'), ['errorField' => 'category_id']);
        return $rules;
    }
}
