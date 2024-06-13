<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaOrdemServicoEscolaTrait;
use App\Entities\Relations\UsuarioSupervisorTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_os_escola
 * @property int $id_usuario
 * @property int|null $id_supervisor
 * @property int|null $id_usuario_sub1
 * @property Time|null $data_substituicao1
 * @property int|null $id_usuario_sub2
 * @property Time|null $data_substituicao2
 * @property int|null $id_departamento
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int|null $id_cargo
 * @property int|null $id_funcao
 * @property int|null $id_funcao_2m
 * @property int|null $id_funcao_3m
 * @property int|null $id_funcao_1t
 * @property int|null $id_funcao_2t
 * @property int|null $id_funcao_3t
 * @property int|null $id_funcao_1n
 * @property int|null $id_funcao_2n
 * @property int|null $id_funcao_3n
 * @property null|string $municipio
 * @property float|null $valor_hora
 * @property int|null $qtde_dias
 * @property int|null $qtde_semanas
 * @property float|null $horas_diarias
 * @property float|null $horas_semanais
 * @property float|null $horas_mensais
 * @property float|null $horas_semestre
 * @property float|null $faturamento_semestral_projetado
 * @property float $desconto_mensal_1
 * @property float $desconto_mensal_2
 * @property float $desconto_mensal_3
 * @property float $desconto_mensal_4
 * @property float $desconto_mensal_5
 * @property float|null $valor_hora_operacional
 * @property float|null $valor_hora_operacional_2
 * @property float|null $valor_hora_operacional_3
 * @property float|null $valor_hora_operacional_1t
 * @property float|null $valor_hora_operacional_2t
 * @property float|null $valor_hora_operacional_3t
 * @property float|null $valor_hora_operacional_1n
 * @property float|null $valor_hora_operacional_2n
 * @property float|null $valor_hora_operacional_3n
 * @property float|null $valor_mensal_1
 * @property float|null $valor_mensal_2
 * @property float|null $valor_mensal_3
 * @property float|null $valor_mensal_4
 * @property float|null $valor_mensal_5
 * @property float|null $valor_mensal_6
 * @property float $desconto_mensal_6
 * @property float|null $valor_hora_mensal
 * @property float $desconto_mensal_sub1_1
 * @property float $desconto_mensal_sub1_2
 * @property float $desconto_mensal_sub1_3
 * @property float $desconto_mensal_sub1_4
 * @property float $desconto_mensal_sub1_5
 * @property float $desconto_mensal_sub1_6
 * @property float $desconto_mensal_sub2_1
 * @property float $desconto_mensal_sub2_2
 * @property float $desconto_mensal_sub2_3
 * @property float $desconto_mensal_sub2_4
 * @property float $desconto_mensal_sub2_5
 * @property float $desconto_mensal_sub2_6
 * @property Time|null $horas_mensais_custo
 * @property Time|null $horas_mensais_custo_2
 * @property Time|null $horas_mensais_custo_3
 * @property Time|null $horas_mensais_custo_1t
 * @property Time|null $horas_mensais_custo_2t
 * @property Time|null $horas_mensais_custo_3t
 * @property Time|null $horas_mensais_custo_1n
 * @property Time|null $horas_mensais_custo_2n
 * @property Time|null $horas_mensais_custo_3n
 * @property Time|null $data_inicio_contrato
 * @property Time|null $data_termino_contrato
 * @property float|null $pagamento_inicio
 * @property float|null $pagamento_reajuste
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaOrdemServicoProfissionalEntity extends Entity
{
    use EducacaoInclusivaOrdemServicoEscolaTrait, UsuarioSupervisorTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_os_escola' => 'int',
        'id_usuario' => 'int',
        'id_supervisor' => '?int',
        'id_usuario_sub1' => '?int',
        'data_substituicao1' => '?datetime',
        'id_usuario_sub2' => '?int',
        'data_substituicao2' => '?datetime',
        'id_departamento' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'id_cargo' => '?int',
        'id_funcao' => '?int',
        'id_funcao_2m' => '?int',
        'id_funcao_3m' => '?int',
        'id_funcao_1t' => '?int',
        'id_funcao_2t' => '?int',
        'id_funcao_3t' => '?int',
        'id_funcao_1n' => '?int',
        'id_funcao_2n' => '?int',
        'id_funcao_3n' => '?int',
        'municipio' => '?string',
        'valor_hora' => '?float',
        'qtde_dias' => '?int',
        'qtde_semanas' => '?int',
        'horas_diarias' => '?float',
        'horas_semanais' => '?float',
        'horas_mensais' => '?float',
        'horas_semestre' => '?float',
        'faturamento_semestral_projetado' => '?float',
        'desconto_mensal_1' => 'float',
        'desconto_mensal_2' => 'float',
        'desconto_mensal_3' => 'float',
        'desconto_mensal_4' => 'float',
        'desconto_mensal_5' => 'float',
        'valor_hora_operacional' => '?float',
        'valor_hora_operacional_2' => '?float',
        'valor_hora_operacional_3' => '?float',
        'valor_hora_operacional_1t' => '?float',
        'valor_hora_operacional_2t' => '?float',
        'valor_hora_operacional_3t' => '?float',
        'valor_hora_operacional_1n' => '?float',
        'valor_hora_operacional_2n' => '?float',
        'valor_hora_operacional_3n' => '?float',
        'valor_mensal_1' => '?float',
        'valor_mensal_2' => '?float',
        'valor_mensal_3' => '?float',
        'valor_mensal_4' => '?float',
        'valor_mensal_5' => '?float',
        'valor_mensal_6' => '?float',
        'desconto_mensal_6' => 'float',
        'valor_hora_mensal' => '?float',
        'desconto_mensal_sub1_1' => 'float',
        'desconto_mensal_sub1_2' => 'float',
        'desconto_mensal_sub1_3' => 'float',
        'desconto_mensal_sub1_4' => 'float',
        'desconto_mensal_sub1_5' => 'float',
        'desconto_mensal_sub1_6' => 'float',
        'desconto_mensal_sub2_1' => 'float',
        'desconto_mensal_sub2_2' => 'float',
        'desconto_mensal_sub2_3' => 'float',
        'desconto_mensal_sub2_4' => 'float',
        'desconto_mensal_sub2_5' => 'float',
        'desconto_mensal_sub2_6' => 'float',
        'horas_mensais_custo' => '?datetime',
        'horas_mensais_custo_2' => '?datetime',
        'horas_mensais_custo_3' => '?datetime',
        'horas_mensais_custo_1t' => '?datetime',
        'horas_mensais_custo_2t' => '?datetime',
        'horas_mensais_custo_3t' => '?datetime',
        'horas_mensais_custo_1n' => '?datetime',
        'horas_mensais_custo_2n' => '?datetime',
        'horas_mensais_custo_3n' => '?datetime',
        'data_inicio_contrato' => '?datetime',
        'data_termino_contrato' => '?datetime',
        'pagamento_inicio' => '?float',
        'pagamento_reajuste' => '?float',
    ];
}
