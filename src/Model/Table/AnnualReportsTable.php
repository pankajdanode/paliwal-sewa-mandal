<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class AnnualReportsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('annual_reports');
        $this->setDisplayField('fin_year');
        $this->setPrimaryKey('id');

        // If you like Cake automatic timestamps, you can enable it.
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new'
                ]
            ]
        ]);

        $this->hasOne('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'AnnualReport'],
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);

        /* $this->hasMany('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'AnnualReport'],
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);*/

    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('fin_year', 'Financial year is required')
            ->maxLength('fin_year', 100);
        return $validator;
    }
}
