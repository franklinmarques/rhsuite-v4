<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocacaoTrait;
use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Entities\Relations\EducacaoInclusivaOrdemServicoEscolaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $id_os_escola
 * @property int|null $id_escola
 * @property int|null $codigo
 * @property string $escola
 * @property string $municipio
 * @property string $ordem_servico
 * @property string $contrato
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaAlocacaoEscolaEntity extends Entity
{
    use EducacaoInclusivaAlocacaoTrait,
        EducacaoInclusivaEscolaTrait,
        EducacaoInclusivaOrdemServicoEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_os_escola' => '?int',
        'id_escola' => '?int',
        'codigo' => '?int',
        'escola' => 'string',
        'municipio' => 'string',
        'ordem_servico' => 'string',
        'contrato' => 'string',
    ];
}
