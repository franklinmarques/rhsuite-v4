<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property string $depto
 * @property string $diretoria
 * @property string $coordenador
 * @property string $municipio
 * @property string $supervisor
 * @property int|null $total_faltas
 * @property int|null $total_faltas_justificadas
 * @property int|null $turnover_substituicao
 * @property int|null $turnover_aumento_quadro
 * @property int|null $turnover_desligamento_empresa
 * @property int|null $turnover_desligamento_solicitacao
 * @property int|null $intercorrencias_diretoria
 * @property int|null $intercorrencias_cuidador
 * @property int|null $intercorrencias_alunos
 * @property int|null $acidentes_trabalho
 * @property int|null $total_escolas
 * @property int|null $total_alunos
 * @property int|null $dias_letivos
 * @property int|null $total_cuidadores
 * @property int|null $total_cuidadores_cobrados
 * @property int|null $total_cuidadores_ativos
 * @property int|null $total_cuidadores_afastados
 * @property int|null $total_supervisores
 * @property int|null $total_supervisores_cobrados
 * @property int|null $total_supervisores_ativos
 * @property int|null $total_supervisores_afastados
 * @property float|null $faturamento_projetado
 * @property float|null $faturamento_realizado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CuidadorAlocacaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'depto' => 'string',
        'diretoria' => 'string',
        'coordenador' => 'string',
        'municipio' => 'string',
        'supervisor' => 'string',
        'total_faltas' => '?int',
        'total_faltas_justificadas' => '?int',
        'turnover_substituicao' => '?int',
        'turnover_aumento_quadro' => '?int',
        'turnover_desligamento_empresa' => '?int',
        'turnover_desligamento_solicitacao' => '?int',
        'intercorrencias_diretoria' => '?int',
        'intercorrencias_cuidador' => '?int',
        'intercorrencias_alunos' => '?int',
        'acidentes_trabalho' => '?int',
        'total_escolas' => '?int',
        'total_alunos' => '?int',
        'dias_letivos' => '?int',
        'total_cuidadores' => '?int',
        'total_cuidadores_cobrados' => '?int',
        'total_cuidadores_ativos' => '?int',
        'total_cuidadores_afastados' => '?int',
        'total_supervisores' => '?int',
        'total_supervisores_cobrados' => '?int',
        'total_supervisores_ativos' => '?int',
        'total_supervisores_afastados' => '?int',
        'faturamento_projetado' => '?float',
        'faturamento_realizado' => '?float',
    ];
}
