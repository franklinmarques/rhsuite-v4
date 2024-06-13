<?php

namespace App\Entities;

use App\Entities\Relations\CuidadorEscolaTrait;
use App\Entities\Relations\UsuarioCuidadorTrait;
use App\Models\CuidadorSupervisorModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cuidador
 * @property int $id_escola
 * @property int|null $id_supervisor
 * @property string $turno
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CuidadorSupervisorEntity|array|null $supervisor
 */
class CuidadorCuidadorEntity extends Entity
{
    use CuidadorEscolaTrait, UsuarioCuidadorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cuidador' => 'int',
        'id_escola' => 'int',
        'id_supervisor' => '?int',
        'turno' => 'string',
    ];

    public function getSupervisor(): CuidadorSupervisorEntity|array|null
    {
        return $this->id_supervisor ? (new CuidadorSupervisorModel)->find($this->id_supervisor) : null;
    }
}
