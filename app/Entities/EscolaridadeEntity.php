<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property string $nome
 */
class EscolaridadeEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
    ];
}
