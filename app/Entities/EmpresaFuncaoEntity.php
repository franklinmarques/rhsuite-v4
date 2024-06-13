<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaCargoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cargo
 * @property string $nome
 * @property int|null $ocupacao_cbo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmpresaFuncaoEntity extends Entity
{
    use EmpresaCargoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cargo' => 'int',
        'nome' => 'string',
        'ocupacao_cbo' => '?int',
    ];
}
