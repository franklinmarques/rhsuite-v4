<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property string $nome
 * @property int $total_componentes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoEquipeEntity extends Entity
{
    use EmpresaAreaTrait, EmpresaDepartamentoTrait, EmpresaSetorTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'nome' => 'string',
        'total_componentes' => 'int',
    ];
}
