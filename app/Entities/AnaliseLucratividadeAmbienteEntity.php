<?php

namespace App\Entities;

use App\Models\AnaliseLucratividadeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_analise
 * @property string $nome
 * @property string $categoria
 * @property int $nivel
 * @property int|null $ponto_fraco_forte
 * @property int|null $status
 * @property int|null $peso
 * @property int|null $impacto
 * @property int|null $resultado
 * @property float|null $potencial_valor
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseLucratividadeEntity|array|null $analise_lucratividade
 */
class AnaliseLucratividadeAmbienteEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'categoria' => 'string',
        'nivel' => 'int',
        'ponto_fraco_forte' => '?int',
        'status' => '?int',
        'peso' => '?int',
        'impacto' => '?int',
        'resultado' => '?int',
        'potencial_valor' => '?float',
    ];

    public function getAnaliseLucratividade(): AnaliseLucratividadeEntity|array|null
    {
        return $this->id_analise ? (new AnaliseLucratividadeModel)->find($this->id_analise) : null;
    }
}
