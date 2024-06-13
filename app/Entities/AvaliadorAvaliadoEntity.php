<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property int $avaliado
 * @property int $avaliador_1
 * @property int $avaliador_2
 * @property int $avaliador_3
 * @property int $avaliador_4
 * @property int $avaliador_5
 * @property int $id_avaliacao
 * @property int $status
 */
class AvaliadorAvaliadoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'avaliado' => 'int',
        'avaliador_1' => 'int',
        'avaliador_2' => 'int',
        'avaliador_3' => 'int',
        'avaliador_4' => 'int',
        'avaliador_5' => 'int',
        'id_avaliacao' => 'int',
        'status' => 'int',
    ];
}
