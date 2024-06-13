<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosContratosTable extends Migration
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
                'data_assinatura' => [
                    'type' => 'DATE',
                ],
                'id_depto' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'id_area' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'id_setor' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'id_cargo' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'id_funcao' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'contrato' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'valor_posto' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                ],
                'conversor_dia' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                    'null' => true,
                ],
                'conversor_hora' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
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
            ->addForeignKey('id_depto', 'empresa_departamentos', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_area', 'empresa_areas', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_setor', 'empresa_setores', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_cargo', 'empresa_cargos', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_funcao', 'empresa_funcoes', 'id', 'CASCADE', 'CASCADE')
            ->createTable('usuarios_contratos', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_contratos');
    }
}
