<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property int $id_avaliacao
 * @property string $texto_inicio
 * @property string $texto_cobranca
 * @property string $texto_fim
 */
class EmailAvaliacaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'id_avaliacao' => 'int',
        'texto_inicio' => 'string',
        'texto_cobranca' => 'string',
        'texto_fim' => 'string',
    ];
}
