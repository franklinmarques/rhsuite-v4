<?php

namespace App\Entities;

use App\Entities\Relations\CuidadorAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $id_vinculado
 * @property null|string $cuidador
 * @property null|string $escola
 * @property null|string $municipio
 * @property null|string $supervisor
 * @property null|string $turno
 * @property int|null $dia_inicial
 * @property int|null $dia_limite
 * @property int|null $remanejado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CuidadorAlocadoEntity extends Entity
{
    use CuidadorAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_vinculado' => '?int',
        'cuidador' => '?string',
        'escola' => '?string',
        'municipio' => '?string',
        'supervisor' => '?string',
        'turno' => '?string',
        'dia_inicial' => '?int',
        'dia_limite' => '?int',
        'remanejado' => '?int',
    ];
}
