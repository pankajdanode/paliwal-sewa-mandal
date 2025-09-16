<?php 
declare(strict_types=1);
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ContactsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('contacts');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Please enter a name')
            ->maxLength('name', 150);

        $validator
            ->requirePresence('phone', 'create')
            ->notEmptyString('phone', 'Please enter a phone number')
            ->maxLength('phone', 20);

        $validator
            ->allowEmptyString('phone2')
            ->maxLength('phone2', 20);

        $validator
            ->allowEmptyString('email')
            ->email('email', false, 'Please enter a valid email address')
            ->maxLength('email', 150);

        $validator
            ->allowEmptyString('message');

        $validator
            ->boolean('is_active');

        return $validator;
    }
}
