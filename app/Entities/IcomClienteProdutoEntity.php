<?php

namespace App\Entities;

use App\Entities\Relations\IcomClienteTrait;
use App\Entities\Relations\IcomProdutoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property int $id_produto
 * @property float $valor_faturamento
 * @property float $valor_pagamento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomClienteProdutoEntity extends Entity
{
    use IcomClienteTrait, IcomProdutoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'id_produto' => 'int',
        'valor_faturamento' => 'float',
        'valor_pagamento' => 'float',
    ];
}
