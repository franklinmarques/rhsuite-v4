<?php

namespace App\Entities;

use App\Models\AnaliseIfeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_analise
 * @property int $status
 * @property string $ponto_fraco_forte
 * @property int|null $peso
 * @property int|null $impacto
 * @property int|null $resultado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseIfeEntity|array|null $analise_ife
 */
class AnaliseIfeAmbienteEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int-bool',
        'ponto_fraco_forte' => 'string',
        'peso' => '?int',
        'impacto' => '?int',
        'resultado' => '?int',
    ];

    public function getAnaliseIfe(): AnaliseIfeEntity|array|null
    {
        return $this->id_analise ? (new AnaliseIfeModel)->find($this->id_analise) : null;
    }
}
