<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpModeloTrait;
use App\Entities\Relations\AvaliacaoExpPerguntaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property int|null $id_pergunta
 * @property string $alternativa
 * @property int $peso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AvaliacaoExpAlternativaEntity extends Entity
{
    use AvaliacaoExpModeloTrait, AvaliacaoExpPerguntaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_pergunta' => '?int',
        'alternativa' => 'string',
        'peso' => 'int',
    ];
}
