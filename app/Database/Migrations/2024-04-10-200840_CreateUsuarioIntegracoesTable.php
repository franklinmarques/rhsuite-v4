<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuarioIntegracoesTable extends Migration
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
                'id_usuario' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'data_inicio' => [
                    'type' => 'DATE',
                ],
                'data_termino' => [
                    'type' => 'DATE',
                ],
                'atividades_desenvolvidas' => [
                    'type' => 'TEXT',
                ],
                'realizadores' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'observacoes' => [
                    'type' => 'TEXT',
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
            ->addForeignKey('id_usuario', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->createTable('usuarios_integracoes', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_integracoes');
    }
}
