<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $tipo_comportamental
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaJungCaracteristicaEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'tipo_comportamental' => 'string',
        'nome' => 'string',
    ];
}
