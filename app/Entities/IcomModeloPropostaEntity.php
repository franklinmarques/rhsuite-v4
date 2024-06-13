<?php

namespace App\Entities;

use App\Entities\Relations\IcomProdutoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_produto
 * @property string $nome
 * @property null|string $descricao_abertura
 * @property null|string $descricao_objeto
 * @property null|string $descricao_complemento
 * @property null|string $descricao_condicoes_pagamento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomModeloPropostaEntity extends Entity
{
    use IcomProdutoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_produto' => 'int',
        'nome' => 'string',
        'descricao_abertura' => '?string',
        'descricao_objeto' => '?string',
        'descricao_complemento' => '?string',
        'descricao_condicoes_pagamento' => '?string',
    ];
}
