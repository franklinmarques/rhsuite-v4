<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_cargo
 */
class FuncionarioCargoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_cargo' => 'int',
    ];
}
