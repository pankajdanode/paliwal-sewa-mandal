<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class WhatsappBulkLogsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('whatsapp_bulk_logs');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('message_type', 'create')
            ->notEmptyString('message_type')
            ->inList('message_type', ['text','template']);

        $validator->allowEmptyString('template_name');
        $validator->allowEmptyString('language_code');
        $validator->allowEmptyString('text_message');

        $validator->integer('recipients_total');
        $validator->integer('success_count');
        $validator->integer('failed_count');

        return $validator;
    }
}
