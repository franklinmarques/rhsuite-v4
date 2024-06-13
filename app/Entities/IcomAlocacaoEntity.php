<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_depto
 * @property int $id_area
 * @property int $id_setor
 * @property int $mes
 * @property int $ano
 * @property Time|null $data_aprovacao_pagto
 * @property null|string $id_usuario_aprovador_pagto
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomAlocacaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'mes' => 'int-bool',
        'ano' => 'int',
        'data_aprovacao_pagto' => '?datetime',
        'id_usuario_aprovador_pagto' => '?string',
    ];
}
