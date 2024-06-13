<?php

namespace App\Entities;

use App\Entities\Relations\PesquisaModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_modelo
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaEntity extends Entity
{
    use PesquisaModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_modelo' => 'int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
    ];
}
