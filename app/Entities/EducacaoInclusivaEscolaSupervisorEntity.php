<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Entities\Relations\EducacaoInclusivaSupervisorTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_escola
 * @property int $id_supervisor
 * @property int $id_usuario
 * @property null|string $turno
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaEscolaSupervisorEntity extends Entity
{
    use EducacaoInclusivaEscolaTrait, EducacaoInclusivaSupervisorTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_escola' => 'int',
        'id_supervisor' => 'int',
        'id_usuario' => 'int',
        'turno' => '?string',
    ];
}
