<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class AnnualReportsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('annual_report');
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
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('fin_year', 'Financial year is required')
            ->maxLength('fin_year', 100);
        return $validator;
    }
}
