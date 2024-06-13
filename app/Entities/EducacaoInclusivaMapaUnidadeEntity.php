<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocacaoTrait;
use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $id_escola
 * @property string $escola
 * @property string $municipio
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaMapaUnidadeEntity extends Entity
{
    use EducacaoInclusivaAlocacaoTrait, EducacaoInclusivaEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_escola' => '?int',
        'escola' => 'string',
        'municipio' => 'string',
    ];
}
