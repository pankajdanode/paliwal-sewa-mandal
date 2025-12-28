<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;

class ScholarshipRecommendationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('scholarship_recommendations');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Scholarships', [
            'foreignKey' => 'scholarship_id'
        ]);
        
    }
}


?>