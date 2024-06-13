<?php

namespace App\Entities;

use App\Entities\Relations\CompetenciaModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_modelo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CompetenciaDimensaoEntity extends Entity
{
    use CompetenciaModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_modelo' => 'int',
    ];
}
