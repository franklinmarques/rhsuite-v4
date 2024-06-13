<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmpresaCargosTable extends Migration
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
                'id_empresa' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'familia_cbo' => [
                    'type' => 'INT',
                    'constraint' => 6,
                    'unsigned' => true,
                    'zerofill' => true,
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ])
            ->addPrimaryKey('id')
            ->addForeignKey('id_empresa', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->addUniqueKey(['id_empresa', 'nome'])
            ->createTable('empresa_cargos', true, ['ENGINE' => 'InnoDB']);
        $this->forge
            ->addForeignKey('id_cargo', 'empresa_cargos', 'id', 'CASCADE', 'SET NULL')
            ->processIndexes('usuarios');
    }

    public function down(): void
    {
        $this->forge->dropTable('empresa_cargos');
    }
}
