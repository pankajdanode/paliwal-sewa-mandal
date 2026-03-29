<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class KaryakariniTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // Set table name explicitly (in case Cake can't guess from pluralization)
        $this->setTable('karyakarini');

        // Set primary key
        $this->setPrimaryKey('id');

        // Set display field (optional, used in dropdowns etc.)
        $this->setDisplayField('name');

        // Behaviors
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                ]
            ]
        ]);

        $this->hasMany('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'Karyakarini']
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('name', 'Name is required')
            ->maxLength('name', 50);

        $validator
            ->maxLength('designation', 50);

        $validator
            ->allowEmptyFile('image_url');

        $validator
            ->date('valid_till')
            ->allowEmptyDate('valid_till');

        $validator
            ->integer('is_permanent_member')
            ->allowEmptyString('is_permanent_member');

        return $validator;
    }
}
