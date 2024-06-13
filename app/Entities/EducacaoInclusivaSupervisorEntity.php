<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $depto
 * @property int $area
 * @property int $setor
 * @property int $ano
 * @property int $semestre
 * @property Time|null $carga_horaria
 * @property null|string $saldo_acumulado_horas
 * @property int|null $is_coordenador
 * @property int|null $is_supervisor
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaSupervisorEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'depto' => 'int',
        'area' => 'int',
        'setor' => 'int',
        'ano' => 'int',
        'semestre' => 'int-bool',
        'carga_horaria' => '?datetime',
        'saldo_acumulado_horas' => '?string',
        'is_coordenador' => '?int-bool',
        'is_supervisor' => '?int-bool',
    ];
}
