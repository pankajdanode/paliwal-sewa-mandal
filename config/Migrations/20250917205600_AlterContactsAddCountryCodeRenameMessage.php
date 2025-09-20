<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AlterContactsAddCountryCodeRenameMessage extends AbstractMigration
{
    public function change(): void
    {
        if (!$this->hasTable('contacts')) {
            return;
        }

        $table = $this->table('contacts');

        // Rename 'message' to 'contact_information' if not already renamed
        if ($table->hasColumn('message') && !$table->hasColumn('contact_information')) {
            $table->renameColumn('message', 'contact_information');
        }

        // Add 'country_code' if it does not exist
        if (!$table->hasColumn('country_code')) {
            $table->addColumn('country_code', 'string', [
                'limit' => 10,
                'null' => false,
                'default' => '+91',
                'after' => 'name',
            ]);
        }

        $table->update();
    }
}
