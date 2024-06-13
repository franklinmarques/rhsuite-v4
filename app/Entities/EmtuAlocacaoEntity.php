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
 * @property int $mes
 * @property int $ano
 * @property int|null $dia_fechamento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmtuAlocacaoEntity extends Entity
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
        'mes' => 'int',
        'ano' => 'int',
        'dia_fechamento' => '?int',
    ];
}
