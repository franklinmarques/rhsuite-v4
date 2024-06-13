<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosDocumentosTable extends Migration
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
                'tipo' => [
                    'type' => 'INT',
                    'constraint' => 1,
                    'comment' => '1=currículo; 2=contrato',
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'arquivo' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'data_inicio' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'data_termino' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'valor_hora_periodo' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                    'null' => true,
                ],
                'valor_mensal' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                    'null' => true,
                ],
                'qtde_horas_mensais' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'localidade' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'status_ativo' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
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
            ->createTable('usuarios_documentos', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_documentos');
    }
}
