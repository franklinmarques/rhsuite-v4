<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property string $nome
 */
class FacilitySubtipoFornecedorEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
    ];
}
