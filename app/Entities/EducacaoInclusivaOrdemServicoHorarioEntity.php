<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaOrdemServicoProfissionalTrait;
use App\Entities\Relations\EmpresaFuncaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_os_profissional
 * @property int|null $id_funcao
 * @property int|null $id_os_profissional_sub1
 * @property int|null $id_funcao_sub1
 * @property Time|null $data_substituicao1
 * @property int|null $id_os_profissional_sub2
 * @property int|null $id_funcao_sub2
 * @property Time|null $data_substituicao2
 * @property int|null $dia_semana
 * @property int|null $periodo
 * @property Time|null $horario_inicio
 * @property Time|null $horario_termino
 * @property int|null $total_dias_mes1
 * @property int|null $total_dias_mes2
 * @property int|null $total_dias_mes3
 * @property int|null $total_dias_mes4
 * @property int|null $total_dias_mes5
 * @property int|null $total_dias_mes6
 * @property float|null $valor_hora
 * @property float|null $horas_diarias
 * @property int|null $qtde_dias
 * @property float|null $horas_semanais
 * @property int|null $qtde_semanas
 * @property float|null $horas_mensais
 * @property float|null $horas_semestre
 * @property float|null $valor_hora_mensal
 * @property float|null $valor_hora_operacional
 * @property Time|null $horas_mensais_custo
 * @property Time|null $data_inicio_contrato
 * @property Time|null $data_termino_contrato
 * @property float|null $desconto_mensal_1
 * @property float|null $desconto_mensal_2
 * @property float|null $desconto_mensal_3
 * @property float|null $desconto_mensal_4
 * @property float|null $desconto_mensal_5
 * @property float|null $desconto_mensal_6
 * @property float|null $valor_mensal_1
 * @property float|null $valor_mensal_2
 * @property float|null $valor_mensal_3
 * @property float|null $valor_mensal_4
 * @property float|null $valor_mensal_5
 * @property float|null $valor_mensal_6
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaOrdemServicoHorarioEntity extends Entity
{
    use EducacaoInclusivaOrdemServicoProfissionalTrait, EmpresaFuncaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_os_profissional' => 'int',
        'id_funcao' => '?int',
        'id_os_profissional_sub1' => '?int',
        'id_funcao_sub1' => '?int',
        'data_substituicao1' => '?datetime',
        'id_os_profissional_sub2' => '?int',
        'id_funcao_sub2' => '?int',
        'data_substituicao2' => '?datetime',
        'dia_semana' => '?int',
        'periodo' => '?int-bool',
        'horario_inicio' => '?datetime',
        'horario_termino' => '?datetime',
        'total_dias_mes1' => '?int',
        'total_dias_mes2' => '?int',
        'total_dias_mes3' => '?int',
        'total_dias_mes4' => '?int',
        'total_dias_mes5' => '?int',
        'total_dias_mes6' => '?int',
        'valor_hora' => '?float',
        'horas_diarias' => '?float',
        'qtde_dias' => '?int',
        'horas_semanais' => '?float',
        'qtde_semanas' => '?int',
        'horas_mensais' => '?float',
        'horas_semestre' => '?float',
        'valor_hora_mensal' => '?float',
        'valor_hora_operacional' => '?float',
        'horas_mensais_custo' => '?datetime',
        'data_inicio_contrato' => '?datetime',
        'data_termino_contrato' => '?datetime',
        'desconto_mensal_1' => '?float',
        'desconto_mensal_2' => '?float',
        'desconto_mensal_3' => '?float',
        'desconto_mensal_4' => '?float',
        'desconto_mensal_5' => '?float',
        'desconto_mensal_6' => '?float',
        'valor_mensal_1' => '?float',
        'valor_mensal_2' => '?float',
        'valor_mensal_3' => '?float',
        'valor_mensal_4' => '?float',
        'valor_mensal_5' => '?float',
        'valor_mensal_6' => '?float',
    ];
}
