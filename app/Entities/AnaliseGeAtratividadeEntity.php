<?php

namespace App\Entities;

use App\Entities\Relations\AnaliseGeProdutoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int|null $peso
 * @property int|null $classificacao
 * @property float|null $indice_relativo
 * @property int|null $indice_padrao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnaliseGeAtratividadeEntity extends Entity
{
    use AnaliseGeProdutoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_produto' => 'int',
        'nome' => 'string',
        'peso' => '?int',
        'classificacao' => '?int',
        'indice_relativo' => '?float',
        'indice_padrao' => '?int',
    ];
}
