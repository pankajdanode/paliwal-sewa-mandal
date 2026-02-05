<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasOne('UserDetails', [
            'foreignKey' => 'user_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);

        /*$this->hasOne('FamilyHeads', [
            'foreignKey' => 'user_id',
            'dependent' => true,
            'cascadeCallbacks' => true
        ]);*/

        $this->hasMany('FamilyMembers', [
            'foreignKey' => 'user_id',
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

    public function validationPasswordChange(Validator $validator): Validator
    {
        $validator
            ->requirePresence('password')
            ->notEmptyString('password', 'Please enter a new password')
            ->minLength('password', 6, 'Password must be at least 6 characters long');

        $validator
            ->add('confirm_password', 'match', [
                'rule' => ['compareWith', 'password'],
                'message' => 'Passwords do not match',
            ]);

        return $validator;
    }
}


?>