<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $cod_mun
 * @property int $cod_uf
 * @property string $municipio
 */
class MunicipioEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'cod_mun' => 'int',
        'cod_uf' => 'int',
        'municipio' => 'string',
    ];
}
