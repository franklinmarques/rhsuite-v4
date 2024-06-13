<?php

namespace App\Entities;

use App\Entities\Relations\CandidatoTrait;
use App\Models\GestaoDeVagaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_candidato
 * @property int $codigo_vaga
 * @property Time $data_cadastro
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read GestaoDeVagaEntity|array|null $gestao_de_vaga
 */
class CandidatoVagaEntity extends Entity
{
    use CandidatoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_candidato' => 'int',
        'codigo_vaga' => 'int',
        'data_cadastro' => 'datetime',
        'status' => '?string',
    ];

    public function getGestaoDeVaga(): GestaoDeVagaEntity|array|null
    {
        return $this->codigo_vaga ? (new GestaoDeVagaModel)->find($this->codigo_vaga) : null;
    }
}
