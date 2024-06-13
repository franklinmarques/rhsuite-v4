<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $nivel
 * @property float $peso
 * @property int $status
 * @property int $atitude
 * @property int $id_competencia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ComportamentoDimensaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'nivel' => 'int',
        'peso' => 'float',
        'status' => 'int',
        'atitude' => 'int',
        'id_competencia' => 'int',
    ];
}
