<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosHorariosTrabalhoTable extends Migration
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
                'turno' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'domingo' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'segunda_feira' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'terca_feira' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'quarta_feira' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'quinta_feira' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'sexta_feira' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'sabado' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'horas_dia' => [
                    'type' => 'TIME',
                ],
                'minutos_descanso_dia' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'horario_entrada' => [
                    'type' => 'TIME',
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
                ],
                'sem_intervalo' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'unsigned' => true,
                    'null' => true,
                ],
                'data_cadastro' => [
                    'type' => 'DATE',
                ],
                'data_edicao' => [
                    'type' => 'DATE',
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
            ->createTable('usuarios_horarios_trabalho', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios_horarios_trabalho');
    }
}
