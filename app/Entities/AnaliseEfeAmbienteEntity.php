<?php

namespace App\Entities;

use App\Models\AnaliseEfeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_analise
 * @property int $status
 * @property string $risco_oportunidade
 * @property int|null $peso
 * @property int|null $impacto
 * @property int|null $probabilidade_ocorrencia
 * @property float|null $resultado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseEfeEntity|array|null $analise_efe
 */
class AnaliseEfeAmbienteEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int-bool',
        'risco_oportunidade' => 'string',
        'peso' => '?int',
        'impacto' => '?int',
        'probabilidade_ocorrencia' => '?int',
        'resultado' => '?float',
    ];

    public function getAnaliseEfe(): AnaliseEfeEntity|array|null
    {
        return $this->id_analise ? (new AnaliseEfeModel)->find($this->id_analise) : null;
    }
}
