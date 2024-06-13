<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioAprovadorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $mes_referencia
 * @property int $ano_referencia
 * @property int $id_usuario_aprovador
 * @property Time $data_aprovacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomFaturamentoAprovacaoEntity extends Entity
{
    use UsuarioAprovadorTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'id_usuario_aprovador' => 'int',
        'data_aprovacao' => 'datetime',
    ];
}
