<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class DesignationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('designations');  // DB table name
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


    public function getDesignationList(){
        return $this->find('list', [
                'keyField' => 'id',
                'valueField' => 'name'
            ])
            ->where(['is_deleted' => 0])
            ->order(['name' => 'ASC'])
            ->toArray();
    }
}
