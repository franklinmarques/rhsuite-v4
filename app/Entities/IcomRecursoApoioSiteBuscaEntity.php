<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $link_acesso
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioSiteBuscaEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'link_acesso' => 'string',
        'observacoes' => '?string',
    ];
}
