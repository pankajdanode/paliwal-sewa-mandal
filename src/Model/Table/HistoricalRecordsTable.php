<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class HistoricalRecordsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('historical_records');  // DB table name
        $this->setPrimaryKey('id');
        $this->setDisplayField('name');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                ],
            ],
        ]);

        
    }

    public function getList(){
        return $this->find('list', [
                'keyField' => 'id',
                'valueField' => 'name'
            ])
            ->where(['is_deleted' => 0])
            ->order(['id' => 'DESC'])
            ->toArray();
    }
}
