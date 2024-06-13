<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Models\EducacaoInclusivaOrdemServicoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_ordem_servico
 * @property int $id_escola
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaOrdemServicoEntity|array|null $ordem_servico
 */
class EducacaoInclusivaOrdemServicoEscolaEntity extends Entity
{
    use EducacaoInclusivaEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_ordem_servico' => 'int',
        'id_escola' => 'int',
    ];

    public function getOrdemServico(): EducacaoInclusivaOrdemServicoEntity|array|null
    {
        return $this->id_ordem_servico ? (new EducacaoInclusivaOrdemServicoModel)->find($this->id_ordem_servico) : null;
    }
}
