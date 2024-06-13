<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoProcessoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_processo
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoAtividadeEntity extends Entity
{
    use DimensionamentoProcessoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_processo' => 'int',
        'nome' => 'string',
    ];
}
