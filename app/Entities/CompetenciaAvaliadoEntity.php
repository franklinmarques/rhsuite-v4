<?php

namespace App\Entities;

use App\Entities\Relations\CompetenciaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_competencia
 * @property int $id_usuario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CompetenciaAvaliadoEntity extends Entity
{
    use CompetenciaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_competencia' => 'int',
        'id_usuario' => 'int',
    ];
}
