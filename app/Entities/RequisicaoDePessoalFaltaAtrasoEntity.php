<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_depto
 * @property int $ano
 * @property int $mes
 * @property int $total_faltas
 * @property int $total_atrasos
 * @property Time|null $tempo_total_atraso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalFaltaAtrasoEntity extends Entity
{
    use EmpresaDepartamentoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => 'int',
        'ano' => 'int',
        'mes' => 'int',
        'total_faltas' => 'int',
        'total_atrasos' => 'int',
        'tempo_total_atraso' => '?datetime',
    ];
}
