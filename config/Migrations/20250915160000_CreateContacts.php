<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateContacts extends AbstractMigration
{
    public function change(): void
    {
        if ($this->hasTable('contacts')) {
            return;
        }

        $table = $this->table('contacts');
        $table
            ->addColumn('name', 'string', [
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('phone', 'string', [
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('phone2', 'string', [
                'limit' => 20,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('email', 'string', [
                'limit' => 150,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('message', 'text', [
                'null' => true,
                'default' => null,
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => 1,
                'null' => false,
            ])
            ->addTimestamps('created', 'modified')
            ->create();
    }
}
