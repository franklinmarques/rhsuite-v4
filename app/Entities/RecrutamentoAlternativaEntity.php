<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoModeloTrait;
use App\Entities\Relations\RecrutamentoPerguntaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property int|null $id_pergunta
 * @property string $alternativa
 * @property null|string $peso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoAlternativaEntity extends Entity
{
    use RecrutamentoModeloTrait, RecrutamentoPerguntaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_pergunta' => '?int',
        'alternativa' => 'string',
        'peso' => '?string',
    ];
}
