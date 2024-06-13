<?php

namespace App\Entities;

use App\Entities\Relations\CuidadorEscolaTrait;
use App\Entities\Relations\UsuarioSupervisorTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_supervisor
 * @property int $id_escola
 * @property string $turno
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CuidadorSupervisorEntity extends Entity
{
    use CuidadorEscolaTrait, UsuarioSupervisorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_supervisor' => 'int',
        'id_escola' => 'int',
        'turno' => 'string',
    ];
}
