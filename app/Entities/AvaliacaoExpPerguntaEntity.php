<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property string $pergunta
 * @property string $tipo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AvaliacaoExpPerguntaEntity extends Entity
{
    use AvaliacaoExpModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'pergunta' => 'string',
        'tipo' => 'string',
    ];
}
