<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateArquivosTempTable extends Migration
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
                'arquivo' => [
                    'type' => 'TEXT',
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
            ->createTable('arquivos_temp', true, ['ENGINE' => 'MyISAM']);
    }

    public function down(): void
    {
        $this->forge->dropTable('arquivos_temp');
    }
}
