<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cargo
 * @property int $id_usuario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoCandidatoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cargo' => 'int',
        'id_usuario' => 'int',
    ];
}
