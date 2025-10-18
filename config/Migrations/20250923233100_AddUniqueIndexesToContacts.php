<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddUniqueIndexesToContacts extends AbstractMigration
{
    public function change(): void
    {
        if (!$this->hasTable('contacts')) {
            return;
        }

        $table = $this->table('contacts');

        // Ensure phone is unique (10-digit, NOT NULL already handled in prior migration)
        if (!$table->hasIndex(['phone'])) {
            $table->addIndex(['phone'], ['unique' => true, 'name' => 'UNQ_contacts_phone']);
        }

        // Ensure email is unique when provided (NULLs allowed as multiple)
        if (!$table->hasIndex(['email'])) {
            $table->addIndex(['email'], ['unique' => true, 'name' => 'UNQ_contacts_email']);
        }

        $table->update();
    }
}
