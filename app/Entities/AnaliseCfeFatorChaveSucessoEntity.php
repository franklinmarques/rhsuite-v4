<?php

namespace App\Entities;

use App\Models\AnaliseCfeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_analise
 * @property string $fator_chave
 * @property int|null $peso
 * @property int|null $impacto
 * @property int|null $resultado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseCfeEntity|array|null $analise_cfe
 */
class AnaliseCfeFatorChaveSucessoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'fator_chave' => 'string',
        'peso' => '?int',
        'impacto' => '?int',
        'resultado' => '?int',
    ];

    public function getAnaliseCfe(): AnaliseCfeEntity|array|null
    {
        return $this->id_analise ? (new AnaliseCfeModel)->find($this->id_analise) : null;
    }
}
