<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEstadosTable extends Migration
{
    public function up(): void
    {
        $this->forge
            ->addField([
                'cod_uf' => [
                    'type' => 'INT',
                    'constraint' => 2,
//                    'unsigned' => true,
                ],
                'estado' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'unique' => true,
                ],
                'uf' => [
                    'type' => 'CHAR',
                    'constraint' => 2,
                    'unique' => true,
                ],
                'cod_capital' => [
                    'type' => 'INT',
                    'constraint' => 7,
//                    'unsigned' => true,
                    'null' => true,
                ],
            ])
            ->addPrimaryKey('cod_uf')
            ->createTable('estados', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('estados');
    }
}
