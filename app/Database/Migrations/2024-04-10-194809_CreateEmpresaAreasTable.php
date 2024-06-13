<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmpresaAreasTable extends Migration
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
                'id_departamento' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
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
            ->addForeignKey('id_departamento', 'empresa_departamentos', 'id', 'CASCADE', 'CASCADE')
            ->addUniqueKey(['id_departamento', 'nome'])
            ->createTable('empresa_areas', true, ['ENGINE' => 'InnoDB']);
        $this->forge
            ->addForeignKey('id_area', 'empresa_areas', 'id', 'CASCADE', 'SET NULL')
            ->processIndexes('usuarios');
    }

    public function down(): void
    {
        $this->forge->dropTable('empresa_areas');
    }
}
