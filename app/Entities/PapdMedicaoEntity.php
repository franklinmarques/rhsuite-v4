<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $ano
 * @property int $mes
 * @property int $total_pacientes_cadastrados
 * @property int $total_pacientes_inativos
 * @property int $total_pacientes_monitorados
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PapdMedicaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'ano' => 'int',
        'mes' => 'int',
        'total_pacientes_cadastrados' => 'int',
        'total_pacientes_inativos' => 'int',
        'total_pacientes_monitorados' => 'int',
    ];
}
