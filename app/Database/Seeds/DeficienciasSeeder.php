<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DeficienciasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 0, 'tipo' => 'Nenhuma'],
            ['id' => 1, 'tipo' => 'Física'],
            ['id' => 2, 'tipo' => 'Auditiva'],
            ['id' => 3, 'tipo' => 'Visual'],
            ['id' => 4, 'tipo' => 'Intelectual'],
            ['id' => 5, 'tipo' => 'Múltipla'],
            ['id' => 6, 'tipo' => 'T.E.A.'],
            ['id' => 7, 'tipo' => 'Amputado (membro superior)'],
            ['id' => 8, 'tipo' => 'Amputado (membro inferior)'],
            ['id' => 9, 'tipo' => 'Amputado (membro superior e inferior)'],
            ['id' => 10, 'tipo' => 'Auditiva (oralizado)'],
            ['id' => 11, 'tipo' => 'Cadeirante'],
            ['id' => 12, 'tipo' => 'Não enquadra na lei'],
            ['id' => 13, 'tipo' => 'Nanismo'],
            ['id' => 14, 'tipo' => 'Visual (monocular e subnormal)'],
            ['id' => 15, 'tipo' => 'Visual (monocular)'],
            ['id' => 16, 'tipo' => 'Visual (subnormal)'],
            ['id' => 17, 'tipo' => 'Auditiva (unilateral)'],
            ['id' => 18, 'tipo' => 'Auditiva (surda)'],
            ['id' => 19, 'tipo' => 'Psicossocial'],
            ['id' => 20, 'tipo' => 'Ostomia'],
            ['id' => 21, 'tipo' => 'Visual (total)'],
        ];
        $this->db->table('deficiencias')->insertBatch($data);
    }
}
