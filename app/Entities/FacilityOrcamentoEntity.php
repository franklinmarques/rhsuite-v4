<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property int $tipo
 * @property int|null $id_subtipo
 */
class FacilityOrcamentoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'tipo' => 'int-bool',
        'id_subtipo' => '?int',
    ];
}
