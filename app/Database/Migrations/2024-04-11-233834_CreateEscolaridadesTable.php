<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEscolaridadesTable extends Migration
{
    public function up(): void
    {
        $this->forge
            ->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'auto_increment' => true,
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'unique' => true,
                ],
            ])
            ->addPrimaryKey('id')
            ->createTable('escolaridades', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('escolaridades');
    }
}
