<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMunicipiosTable extends Migration
{
    public function up(): void
    {
        $this->forge
            ->addField([
                'cod_mun' => [
                    'type' => 'INT',
                    'constraint' => 7,
//                    'unsigned' => true,
                ],
                'cod_uf' => [
                    'type' => 'INT',
                    'constraint' => 2,
//                    'unsigned' => true,
                ],
                'municipio' => [
                    'type' => 'VARCHAR',
                    'constraint' => 40,
                ],
            ])
            ->addPrimaryKey('cod_mun')
            ->addForeignKey('cod_uf', 'estados', 'cod_uf', 'CASCADE', 'CASCADE')
            ->addUniqueKey(['cod_uf', 'municipio'])
            ->createTable('municipios', true, ['ENGINE' => 'InnoDB']);
        $this->forge
            ->addForeignKey('cod_capital', 'municipios', 'cod_mun', 'CASCADE', 'SET NULL')
            ->processIndexes('estados');
    }

    public function down(): void
    {
        $this->forge->dropTable('municipios');
    }
}
