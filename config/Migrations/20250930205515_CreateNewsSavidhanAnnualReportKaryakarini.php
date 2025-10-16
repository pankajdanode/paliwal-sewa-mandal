<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateNewsSavidhanAnnualReportKaryakarini extends AbstractMigration
{
    public function change(): void
    {
        // news
        if (!$this->hasTable('news')) {
            $this->table('news')
                ->addColumn('title', 'string', ['limit' => 2000, 'null' => false])
                ->addColumn('image_url', 'string', ['limit' => 5000, 'null' => true, 'default' => null])
                ->addColumn('created', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => false])
                ->create();
        }

        // savidhan
        if (!$this->hasTable('savidhan')) {
            $this->table('savidhan')
                ->addColumn('title', 'string', ['limit' => 2000, 'null' => false])
                ->addColumn('subtitle', 'string', ['limit' => 2000, 'null' => false])
                ->addColumn('file_url', 'string', ['limit' => 2000, 'null' => false])
                ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => false])
                ->create();
        }

        // annual_report
        if (!$this->hasTable('annual_report')) {
            $this->table('annual_report')
                ->addColumn('fin_year', 'string', ['limit' => 100, 'null' => false])
                ->addColumn('description', 'string', ['limit' => 5000, 'null' => false])
                ->addColumn('file_url', 'string', ['limit' => 5000, 'null' => false])
                ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => false])
                ->create();
        }

        // karyakarini
        if (!$this->hasTable('karyakarini')) {
            $this->table('karyakarini')
                ->addColumn('name', 'string', ['limit' => 50, 'null' => false])
                ->addColumn('designation', 'string', ['limit' => 50, 'null' => true, 'default' => null])
                ->addColumn('image_url', 'string', ['limit' => 500, 'null' => true, 'default' => null])
                ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => false])
                ->addColumn('city', 'string', ['limit' => 50, 'null' => false])
                ->addColumn('valid_till', 'date', ['null' => true, 'default' => null])
                ->addColumn('karyakarini', 'integer', ['limit' => 10, 'null' => false])
                ->addColumn('is_permanent_member', 'integer', ['limit' => 10, 'null' => true, 'default' => 0])
                ->create();
        }
    }
}
