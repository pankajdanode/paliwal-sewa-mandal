<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;

class ScholarshipsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('scholarships');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('ScholarshipDocuments', [
            'foreignKey' => 'scholarship_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);

        $this->hasMany('ScholarshipEducations', [
            'foreignKey' => 'scholarship_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);

        $this->hasMany('ScholarshipRecommendations', [
            'foreignKey' => 'scholarship_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);
    }

    public function beforeSave(EventInterface $event, EntityInterface $entity, \ArrayObject $options): void{
        if ($entity->isNew() && empty($entity->unique_id)) {
            $entity->unique_id = $this->generateMemberId();
        }
    }

    private function generateMemberId(): string{
        // Example: MEM20250615XYZ123
        $prefix = 'PSM';
        $datePart = date('dmY');
        $random = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'), 0, 6);

        // Final ID like MEM20250615XZ3B8Q
        return $prefix . $datePart . $random;
    }
}


?>