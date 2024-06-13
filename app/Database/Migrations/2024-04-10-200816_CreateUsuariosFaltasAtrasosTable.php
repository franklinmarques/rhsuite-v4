<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosFaltasAtrasosTable extends Migration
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
                'id_usuario' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'id_colaborador' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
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
                'data' => [
                    'type' => 'DATE',
                ],
                'falta' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'horas_atraso' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'id_colaborador_sub' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'status' => [
                    'type' => 'CHAR',
                    'constraint' => 2,
                ],
                'glosa_horas' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'glosa_dias' => [
                    'type' => 'INT',
                    'constraint' => 2,
                    'null' => true,
                ],
                'horario_entrada' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'horario_intervalo' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'horario_retorno' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'horario_saida' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'apontamento_positivo' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'apontamento_negativo' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'desconto_folha' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'id_detalhes' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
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
            ->addForeignKey('id_empresa', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_usuario', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_colaborador', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_depto', 'empresa_departamentos', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_area', 'empresa_areas', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_setor', 'empresa_setores', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_colaborador_sub', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->addForeignKey('id_detalhes', 'usuarios', 'id', 'CASCADE', 'CASCADE')
            ->createTable('usuarios_faltas_atrasos', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_faltas_atrasos');
    }
}
