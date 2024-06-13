<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $Id
 * @property null|string $categoria
 */
class CategoriaCursoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'Id' => 'int',
        'categoria' => '?string',
    ];
}
