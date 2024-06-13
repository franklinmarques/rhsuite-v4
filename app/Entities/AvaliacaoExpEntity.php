<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_modelo
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property int $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AvaliacaoExpEntity extends Entity
{
    use AvaliacaoExpModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_modelo' => 'int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'ativo' => 'int-bool',
    ];
}
