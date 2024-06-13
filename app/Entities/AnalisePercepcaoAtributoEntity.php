<?php

namespace App\Entities;

use App\Entities\Relations\AnalisePercepcaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property null|string $descricao
 * @property null|string $descritivo_superior
 * @property null|string $descritivo_inferior
 * @property float|null $media_pontuacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnalisePercepcaoAtributoEntity extends Entity
{
    use AnalisePercepcaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'descritivo_superior' => '?string',
        'descritivo_inferior' => '?string',
        'media_pontuacao' => '?float',
    ];
}
