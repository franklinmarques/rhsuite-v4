<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoEtapaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_etapa
 * @property string $nome
 * @property null|string $descricao
 * @property null|string $unidade_medida
 * @property float|null $valor
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoItemEntity extends Entity
{
    use DimensionamentoEtapaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_etapa' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'unidade_medida' => '?string',
        'valor' => '?float',
    ];
}
