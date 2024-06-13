<?php

namespace App\Entities;

use App\Entities\Relations\FacilityEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class FacilityUnidadeEntity extends Entity
{
    use FacilityEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
    ];
}
