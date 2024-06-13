<?php

namespace App\Entities;

use App\Entities\Relations\AnaliseSwotTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $tipo_ambiente
 * @property string $avaliacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnaliseSwotDimensaoEntity extends Entity
{
    use AnaliseSwotTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'tipo_ambiente' => 'string',
        'avaliacao' => 'string',
    ];
}
