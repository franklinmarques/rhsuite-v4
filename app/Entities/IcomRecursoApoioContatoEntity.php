<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property string $nome_responsavel
 * @property string $nome_empresa
 * @property null|string $telefone
 * @property string $email
 * @property string $motivo_ligacao
 * @property null|string $agente_comercial
 * @property int $possui_interesse
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioContatoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'nome_responsavel' => 'string',
        'nome_empresa' => 'string',
        'telefone' => '?string',
        'email' => 'string',
        'motivo_ligacao' => 'string',
        'agente_comercial' => '?string',
        'possui_interesse' => 'int-bool',
    ];
}
