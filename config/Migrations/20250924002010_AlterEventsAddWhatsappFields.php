<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AlterEventsAddWhatsappFields extends AbstractMigration
{
    public function change(): void
    {
        if (!$this->hasTable('events')) {
            return;
        }
        $table = $this->table('events');
        if (!$table->hasColumn('wa_template_name')) {
            $table->addColumn('wa_template_name', 'string', ['limit' => 191, 'null' => true, 'default' => null, 'after' => 'description']);
        }
        if (!$table->hasColumn('wa_language')) {
            $table->addColumn('wa_language', 'string', ['limit' => 10, 'null' => true, 'default' => null, 'after' => 'wa_template_name']);
        }
        if (!$table->hasColumn('wa_text_message')) {
            $table->addColumn('wa_text_message', 'text', ['null' => true, 'default' => null, 'after' => 'wa_language']);
        }
        $table->update();
    }
}
