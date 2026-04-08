<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class SavidhanTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('savidhan');  // DB table name
        $this->setPrimaryKey('id');
        $this->setDisplayField('title');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                ],
            ],
        ]);

        $this->hasOne('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'Savidhan'],
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);

        /* $this->hasMany('Uploads', [
            'foreignKey' => 'foreign_key',
            'conditions' => ['Uploads.model' => 'Savidhan'],
            'dependent' => true,
            'cascadeCallbacks' => true
        ]); */
    }
}
