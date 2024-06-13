<?php

namespace App\Entities;

use App\Libraries\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int $tipo
 * @property int $id_subtipo
 * @property int|null $vinculo
 * @property null|string $vinculo_old
 * @property null|string $pessoa_contato
 * @property null|string $telefone
 * @property null|string $email
 * @property int $status
 */
class FacilityFornecedorPrestadorEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'int-bool',
        'id_subtipo' => 'int',
        'vinculo' => '?int-bool',
        'vinculo_old' => '?string',
        'pessoa_contato' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'status' => 'int-bool',
    ];
}
