<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EscolaridadesSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 0, 'nome' => 'Nenhuma'],
            ['id' => 1, 'nome' => 'Ensino Fundamental (cursando)'],
            ['id' => 2, 'nome' => 'Ensino Fundamental (incompleto)'],
            ['id' => 3, 'nome' => 'Ensino Fundamental (completo)'],
            ['id' => 4, 'nome' => 'Ensino Médio (cursando)'],
            ['id' => 5, 'nome' => 'Ensino Médio (incompleto)'],
            ['id' => 6, 'nome' => 'Ensino Médio (completo)'],
            ['id' => 7, 'nome' => 'Ensino medio técnico/profissionalizante (cursando)'],
            ['id' => 8, 'nome' => 'Ensino medio técnico/profissionalizante (incompleto)'],
            ['id' => 9, 'nome' => 'Ensino medio técnico/profissionalizante (completo)'],
            ['id' => 10, 'nome' => 'Ensino Superior (cursando)'],
            ['id' => 11, 'nome' => 'Ensino Superior (incompleto)'],
            ['id' => 12, 'nome' => 'Ensino Superior (completo)'],
            ['id' => 13, 'nome' => 'Pós-Graduação (cursando)'],
            ['id' => 14, 'nome' => 'Pós-Graduação (incompleta)'],
            ['id' => 15, 'nome' => 'Pós-Graduação (completo)'],
            ['id' => 16, 'nome' => 'Mestrado (cursando)'],
            ['id' => 17, 'nome' => 'Mestrado (incompleto)'],
            ['id' => 18, 'nome' => 'Mestrado (completo)'],
        ];
        $this->db->table('escolaridades')->insertBatch($data);
    }
}
