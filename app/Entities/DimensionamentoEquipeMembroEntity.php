<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoEquipeTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_equipe
 * @property int $id_usuario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoEquipeMembroEntity extends Entity
{
    use DimensionamentoEquipeTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_equipe' => 'int',
        'id_usuario' => 'int',
    ];
}
