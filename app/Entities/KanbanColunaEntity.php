<?php

namespace App\Entities;

use App\Entities\Relations\KanbanQuadroTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_quadro
 * @property string $nome
 * @property null|string $cor
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class KanbanColunaEntity extends Entity
{
    use KanbanQuadroTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_quadro' => 'int',
        'nome' => 'string',
        'cor' => '?string',
    ];
}
