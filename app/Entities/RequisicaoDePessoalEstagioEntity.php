<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $destino_email
 * @property string $email_responsavel
 * @property null|string $mensagem
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalEstagioEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'destino_email' => 'string',
        'email_responsavel' => 'string',
        'mensagem' => '?string',
    ];
}
