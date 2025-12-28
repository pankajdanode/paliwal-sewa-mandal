<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;

class ScholarshipEducationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('scholarship_educations');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Scholarships', [
            'foreignKey' => 'scholarship_id'
        ]);
        
    }
}


?>