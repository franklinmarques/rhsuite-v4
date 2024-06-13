<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_empresa
 * @property Time $data_demissao
 * @property int $motivo_demissao
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioDemissaoEntity extends Entity
{
    use UsuarioEmpresaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_empresa' => 'int',
        'data_demissao' => 'datetime',
        'motivo_demissao' => 'int',
        'observacoes' => '?string',
    ];
}
