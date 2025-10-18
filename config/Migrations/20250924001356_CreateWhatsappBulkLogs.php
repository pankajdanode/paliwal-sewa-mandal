<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateWhatsappBulkLogs extends AbstractMigration
{
    public function change(): void
    {
        if ($this->hasTable('whatsapp_bulk_logs')) {
            return;
        }

        $table = $this->table('whatsapp_bulk_logs');
        $table
            ->addColumn('event_id', 'integer', ['null' => true, 'default' => null])
            ->addColumn('message_type', 'string', ['limit' => 16, 'null' => false]) // text | template
            ->addColumn('template_name', 'string', ['limit' => 191, 'null' => true, 'default' => null])
            ->addColumn('language_code', 'string', ['limit' => 10, 'null' => true, 'default' => null])
            ->addColumn('text_message', 'text', ['null' => true, 'default' => null])
            ->addColumn('recipients_total', 'integer', ['default' => 0, 'null' => false])
            ->addColumn('success_count', 'integer', ['default' => 0, 'null' => false])
            ->addColumn('failed_count', 'integer', ['default' => 0, 'null' => false])
            ->addColumn('meta', 'text', ['null' => true, 'default' => null]) // optional JSON: e.g., subset of results
            ->addColumn('created', 'datetime', ['null' => false, 'default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('modified', 'datetime', ['null' => true, 'default' => null])
            ->addIndex(['event_id'])
            ->create();
    }
}
