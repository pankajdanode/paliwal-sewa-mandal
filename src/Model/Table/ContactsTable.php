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
            ->requirePresence('country_code', 'create')
            ->notEmptyString('country_code', 'Please select country code')
            ->add('country_code', 'validFormat', [
                'rule' => function ($value, $context) {
                    return (bool)preg_match('/^\+\d{1,4}$/', (string)$value);
                },
                'message' => 'Country code must be like +91',
            ])
            ->maxLength('country_code', 10);

        $validator
            ->requirePresence('phone', 'create')
            ->notEmptyString('phone', 'Please enter a phone number')
            ->add('phone', 'tenDigits', [
                'rule' => function ($value, $context) {
                    return (bool)preg_match('/^\d{10}$/', (string)$value);
                },
                'message' => 'Phone must be a 10 digit number',
            ])
            ->maxLength('phone', 10);

        $validator
            ->allowEmptyString('phone2')
            ->add('phone2', 'tenDigitsIfProvided', [
                'rule' => function ($value, $context) {
                    if ($value === null || $value === '') return true;
                    return (bool)preg_match('/^\d{10}$/', (string)$value);
                },
                'message' => 'Alternate phone must be a 10 digit number',
            ])
            ->maxLength('phone2', 10);

        $validator
            ->allowEmptyString('email')
            ->email('email', false, 'Please enter a valid email address')
            ->maxLength('email', 150);

        $validator
            ->allowEmptyString('contact_information');

        $validator
            ->boolean('is_active');

        return $validator;
    }
}
