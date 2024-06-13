<?php

namespace App\Entities;

use App\Entities\Relations\FacilityEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_facility_empresa
 * @property string $nome
 * @property int $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class FacilityEmpresaItemEntity extends Entity
{
    use FacilityEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_facility_empresa' => '?int',
        'nome' => 'string',
        'ativo' => 'int-bool',
    ];
}
