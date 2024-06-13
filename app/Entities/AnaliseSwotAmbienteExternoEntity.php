<?php

namespace App\Entities;

use App\Entities\Relations\AnaliseSwotTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $status
 * @property string $risco_oportunidade
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnaliseSwotAmbienteExternoEntity extends Entity
{
    use AnaliseSwotTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int-bool',
        'risco_oportunidade' => 'string',
    ];
}
