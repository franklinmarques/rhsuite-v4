<?php

namespace App\Entities;

use App\Entities\Relations\AnalisePercepcaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnalisePercepcaoConcorrenteEntity extends Entity
{
    use AnalisePercepcaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
    ];
}
