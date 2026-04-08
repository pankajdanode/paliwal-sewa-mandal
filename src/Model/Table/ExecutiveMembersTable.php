<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ExecutiveMembersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // Set table name explicitly (in case Cake can't guess from pluralization)
        $this->setTable('executive_members');

        // Set primary key
        $this->setPrimaryKey('id');

        // Set display field (optional, used in dropdowns etc.)
        $this->setDisplayField('full_name');

        // Behaviors
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                ]
            ]
        ]);

        $this->hasOne('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'ExecutiveMember'],
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);

        /*$this->hasMany('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'Karyakarini']
        ]);*/
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('full_name', 'Name is required')
            ->maxLength('full_name', 50);

        $validator
            ->maxLength('designation_id', 50);

        

        return $validator;
    }
}
