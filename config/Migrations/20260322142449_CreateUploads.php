<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateUploads extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('uploads');

        $table
            ->addColumn('model', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('foreign_key', 'biginteger', [
                'null' => false,
            ])
            ->addColumn('file_name', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('file_path', 'string', [
                'limit' => 500,
                'null' => false,
            ])
            ->addColumn('file_type', 'string', [
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('file_title', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('file_size', 'integer', [
                'null' => true,
            ])
            ->addColumn('mime_type', 'string', [
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('category', 'string', [
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('is_main', 'boolean', [
                'default' => false,
            ])
            ->addColumn('uploaded_by', 'biginteger', [
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'update' => 'CURRENT_TIMESTAMP',
            ])
            ->addIndex(['model', 'foreign_key'])
            ->create();
    }
}