<?php

namespace App\Entities;

use App\Entities\Relations\CompraSubtipoFornecedorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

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
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CompraFornecedorPrestadorEntity extends Entity
{
    use CompraSubtipoFornecedorTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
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
