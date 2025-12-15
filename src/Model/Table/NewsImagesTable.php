<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;

class NewsImagesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('news_images');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('News', [
            'foreignKey' => 'news_id'
        ]);
        
    }
}


?>