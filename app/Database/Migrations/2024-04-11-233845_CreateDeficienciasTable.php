<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDeficienciasTable extends Migration
{
    public function up(): void
    {
        $this->forge
            ->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'tipo' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'unique' => true,
                ],
            ])
            ->addPrimaryKey('id')
            ->createTable('deficiencias', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('deficiencias');
    }
}
