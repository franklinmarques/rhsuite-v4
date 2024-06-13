<?php

namespace App\Entities;

use App\Entities\Relations\CuidadorAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $id_aluno
 * @property string $aluno
 * @property string $escola
 * @property string $supervisor
 * @property string $hipotese_diagnostica
 * @property string $turno
 * @property string $status
 * @property int|null $dia_inicial
 * @property int|null $dia_limite
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CuidadorMatriculadoEntity extends Entity
{
    use CuidadorAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_aluno' => '?int',
        'aluno' => 'string',
        'escola' => 'string',
        'supervisor' => 'string',
        'hipotese_diagnostica' => 'string',
        'turno' => 'string',
        'status' => 'string',
        'dia_inicial' => '?int',
        'dia_limite' => '?int',
    ];
}
