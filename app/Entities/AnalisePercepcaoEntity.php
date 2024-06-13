<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property Time $data
 * @property string $tipo
 * @property null|string $descricao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnalisePercepcaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data' => 'datetime',
        'tipo' => 'string',
        'descricao' => '?string',
    ];
}
