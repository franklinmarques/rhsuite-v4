<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $cargo
 * @property string $funcao
 * @property int $peso_competencias_tecnicas
 * @property int $peso_competencias_comportamentais
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CargoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'cargo' => 'string',
        'funcao' => 'string',
        'peso_competencias_tecnicas' => 'int',
        'peso_competencias_comportamentais' => 'int',
    ];
}
