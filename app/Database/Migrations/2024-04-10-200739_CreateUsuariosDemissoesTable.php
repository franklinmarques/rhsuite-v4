<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosDemissoesTable extends Migration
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
                'id_empresa' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'data_demissao' => [
                    'type' => 'DATE',
                ],
                'motivo_demissao' => [
                    'type' => 'SMALLINT',
                    'constraint' => 1,
                ],
                'observacoes' => [
                    'type' => 'LONGTEXT',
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
            ->addForeignKey('id_empresa', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->createTable('usuarios_demissoes', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_demissoes');
    }
}
