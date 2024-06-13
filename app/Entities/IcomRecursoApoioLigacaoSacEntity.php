<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property string $nome_empresa
 * @property string $protocolo
 * @property null|string $telefone
 * @property string $atendimento
 * @property string $tipo_servico
 * @property int $privado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioLigacaoSacEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'nome_empresa' => 'string',
        'protocolo' => 'string',
        'telefone' => '?string',
        'atendimento' => 'string',
        'tipo_servico' => 'string',
        'privado' => 'int-bool',
    ];
}
