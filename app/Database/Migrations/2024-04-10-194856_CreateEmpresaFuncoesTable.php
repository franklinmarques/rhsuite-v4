<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmpresaFuncoesTable extends Migration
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
                'id_cargo' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'ocupacao_cbo' => [
                    'type' => 'INT',
                    'constraint' => 2,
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
            ->addForeignKey('id_cargo', 'empresa_cargos', 'id', 'CASCADE', 'CASCADE')
            ->addUniqueKey(['id_cargo', 'nome'])
            ->createTable('empresa_funcoes', true, ['ENGINE' => 'InnoDB']);
        $this->forge
            ->addForeignKey('id_funcao', 'empresa_funcoes', 'id', 'CASCADE', 'SET NULL')
            ->processIndexes('usuarios');
    }

    public function down(): void
    {
        $this->forge->dropTable('empresa_funcoes');
    }
}
