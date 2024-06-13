<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property string $tipo
 */
class DeficienciaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'tipo' => 'string',
    ];
}
