<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class NewsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // DB table name
        $this->setTable('news');
        $this->setPrimaryKey('id');
        $this->setDisplayField('title');

        // Auto timestamp
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);
    }
}
