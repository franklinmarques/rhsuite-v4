<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $Id
 * @property null|string $area_conhecimento
 */
class AreaConhecimentoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'Id' => 'int',
        'area_conhecimento' => '?string',
    ];
}
