<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $mes
 * @property int $ano
 * @property int|null $total_colaboradores_ativos
 * @property int|null $total_colaboradores_admitidos
 * @property int|null $total_colaboradores_demitidos
 * @property int|null $total_colaboradores_justa_causa
 * @property int|null $total_colaboradores_desligados
 * @property int|null $total_temporarios_em_6_meses
 * @property int|null $total_acidentes
 * @property int|null $total_maternidade
 * @property int|null $total_aposentadoria
 * @property int|null $total_doenca
 * @property int|null $total_faltas_st
 * @property int|null $total_faltas_cd
 * @property int|null $total_faltas_gp
 * @property int|null $total_faltas_cdh
 * @property int|null $total_faltas_icom
 * @property int|null $total_faltas_adm
 * @property int|null $total_faltas_prj
 * @property int|null $total_colaboradores
 * @property int|null $total_atrasos_4_horas
 * @property int|null $total_atrasos_8_horas
 * @property int|null $total_faltas_1_dia
 * @property int|null $total_faltas_2_dias
 * @property int|null $total_faltas_3_dias
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class GestaoDePessoalIndicadorEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'mes' => 'int',
        'ano' => 'int',
        'total_colaboradores_ativos' => '?int',
        'total_colaboradores_admitidos' => '?int',
        'total_colaboradores_demitidos' => '?int',
        'total_colaboradores_justa_causa' => '?int',
        'total_colaboradores_desligados' => '?int',
        'total_temporarios_em_6_meses' => '?int',
        'total_acidentes' => '?int',
        'total_maternidade' => '?int',
        'total_aposentadoria' => '?int',
        'total_doenca' => '?int',
        'total_faltas_st' => '?int',
        'total_faltas_cd' => '?int',
        'total_faltas_gp' => '?int',
        'total_faltas_cdh' => '?int',
        'total_faltas_icom' => '?int',
        'total_faltas_adm' => '?int',
        'total_faltas_prj' => '?int',
        'total_colaboradores' => '?int',
        'total_atrasos_4_horas' => '?int',
        'total_atrasos_8_horas' => '?int',
        'total_faltas_1_dia' => '?int',
        'total_faltas_2_dias' => '?int',
        'total_faltas_3_dias' => '?int',
    ];
}
