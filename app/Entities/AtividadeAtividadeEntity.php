<?php

namespace App\Entities;

use App\Models\AtividadeEtapaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_etapa
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property AtividadeEtapaEntity|array|null $atividade_etapa
 */
class AtividadeAtividadeEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_etapa' => 'int',
        'nome' => 'string',
    ];

    public function getAtividadeEtapa(): AtividadeEtapaEntity|array|null
    {
        return $this->id_etapa ? (new AtividadeEtapaModel)->find($this->id_etapa) : null;
    }
}
