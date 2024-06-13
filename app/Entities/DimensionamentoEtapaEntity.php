<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoAtividadeTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_atividade
 * @property string $nome
 * @property int|null $tipo_atividade
 * @property int|null $grau_complexidade
 * @property int|null $tamanho_item
 * @property float|null $peso_item
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoEtapaEntity extends Entity
{
    use DimensionamentoAtividadeTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_atividade' => 'int',
        'nome' => 'string',
        'tipo_atividade' => '?int-bool',
        'grau_complexidade' => '?int-bool',
        'tamanho_item' => '?int-bool',
        'peso_item' => '?float',
    ];
}
