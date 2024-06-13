<?php

namespace App\Entities;

use App\Entities\Relations\FacilityItemTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_item
 * @property string $nome
 * @property string $tipo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class FacilityEmpresaRevisaoEntity extends Entity
{
    use FacilityItemTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_item' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
    ];
}
