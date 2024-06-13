<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaOrdemServicoAlunoTrait;
use App\Entities\Relations\EducacaoInclusivaOrdemServicoHorarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_os_aluno
 * @property int $id_os_horario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaOrdemServicoTurmaEntity extends Entity
{
    use EducacaoInclusivaOrdemServicoAlunoTrait, EducacaoInclusivaOrdemServicoHorarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_os_aluno' => 'int',
        'id_os_horario' => 'int',
    ];
}
