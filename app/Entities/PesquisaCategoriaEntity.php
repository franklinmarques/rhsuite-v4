<?php

namespace App\Entities;

use App\Entities\Relations\PesquisaModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property string $categoria
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaCategoriaEntity extends Entity
{
    use PesquisaModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'categoria' => 'string',
    ];
}
