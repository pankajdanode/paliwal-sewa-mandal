<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class NewsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('news');

        // DB table name
        $this->setTable('news');
        $this->setPrimaryKey('id');
        $this->setDisplayField('title');

        $this->addBehavior('Timestamp');

        $this->hasMany('NewsImages', [
            'foreignKey' => 'news_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);
        
    }
}
