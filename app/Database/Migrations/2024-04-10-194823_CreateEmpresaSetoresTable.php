<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmpresaSetoresTable extends Migration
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
                'id_area' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'cnpj' => [
                    'type' => 'VARCHAR',
                    'constraint' => 18,
                    'null' => true,
                    'unique' => true,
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
            ->addForeignKey('id_area', 'empresa_areas', 'id', 'CASCADE', 'CASCADE')
            ->addUniqueKey(['id_area', 'nome'])
            ->createTable('empresa_setores', true, ['ENGINE' => 'InnoDB']);
        $this->forge
            ->addForeignKey('id_setor', 'empresa_setores', 'id', 'CASCADE', 'SET NULL')
            ->processIndexes('usuarios');
    }

    public function down(): void
    {
        $this->forge->dropTable('empresa_setores');
    }
}
