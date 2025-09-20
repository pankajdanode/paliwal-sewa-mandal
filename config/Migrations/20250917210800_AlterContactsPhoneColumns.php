<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AlterContactsPhoneColumns extends AbstractMigration
{
    public function change(): void
    {
        if (!$this->hasTable('contacts')) {
            return;
        }

        $table = $this->table('contacts');

        // Add phone2 if not exists
        if (!$table->hasColumn('phone2')) {
            $table->addColumn('phone2', 'string', [
                'limit' => 10,
                'null' => true,
                'default' => null,
                'after' => 'phone',
            ]);
        }

        // Modify phone to be NOT NULL and 10 length
        if ($table->hasColumn('phone')) {
            $table->changeColumn('phone', 'string', [
                'limit' => 10,
                'null' => false,
            ]);
        }

        $table->update();
    }
}
