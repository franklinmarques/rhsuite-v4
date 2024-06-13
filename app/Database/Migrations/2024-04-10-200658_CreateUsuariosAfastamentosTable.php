<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosAfastamentosTable extends Migration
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
                'data_afastamento' => [
                    'type' => 'DATE',
                ],
                'motivo_afastamento' => [
                    'type' => 'SMALLINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'motivo_afastamento_bck' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'data_pericia_medica' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'data_limite_beneficio' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'data_retorno' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'historico_afastamento' => [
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
            ->addForeignKey('id_empresa', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->createTable('usuarios_afastamentos', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_afastamentos');
    }
}
