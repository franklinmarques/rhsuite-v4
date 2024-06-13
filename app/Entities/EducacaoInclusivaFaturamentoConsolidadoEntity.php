<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_medicao_mensal
 * @property int $id_alocacao
 * @property string $cargo
 * @property string $funcao
 * @property float $valor_hora_mes1
 * @property float $valor_hora_mes2
 * @property float $valor_hora_mes3
 * @property float $valor_hora_mes4
 * @property float $valor_hora_mes5
 * @property float $valor_hora_mes6
 * @property float $valor_hora_mes7
 * @property string $total_horas_mes1
 * @property string $total_horas_mes2
 * @property string $total_horas_mes3
 * @property string $total_horas_mes4
 * @property string $total_horas_mes5
 * @property string $total_horas_mes6
 * @property string $total_horas_mes7
 * @property float|null $valor_faturado_mes1
 * @property float|null $valor_faturado_mes2
 * @property float|null $valor_faturado_mes3
 * @property float|null $valor_faturado_mes4
 * @property float|null $valor_faturado_mes5
 * @property float|null $valor_faturado_mes6
 * @property float|null $valor_faturado_mes7
 * @property int|null $total_escolas
 * @property int|null $total_alunos
 * @property int|null $total_cuidadores
 * @property null|string $total_horas_projetadas
 * @property null|string $total_horas_realizadas
 * @property float|null $receita_projetada
 * @property float|null $receita_efetuada
 * @property float|null $pagamentos_efetuados
 * @property float|null $resultado
 * @property float|null $resultado_percentual
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaFaturamentoConsolidadoEntity extends Entity
{
    use EducacaoInclusivaAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_medicao_mensal' => '?int',
        'id_alocacao' => 'int',
        'cargo' => 'string',
        'funcao' => 'string',
        'valor_hora_mes1' => 'float',
        'valor_hora_mes2' => 'float',
        'valor_hora_mes3' => 'float',
        'valor_hora_mes4' => 'float',
        'valor_hora_mes5' => 'float',
        'valor_hora_mes6' => 'float',
        'valor_hora_mes7' => 'float',
        'total_horas_mes1' => 'string',
        'total_horas_mes2' => 'string',
        'total_horas_mes3' => 'string',
        'total_horas_mes4' => 'string',
        'total_horas_mes5' => 'string',
        'total_horas_mes6' => 'string',
        'total_horas_mes7' => 'string',
        'valor_faturado_mes1' => '?float',
        'valor_faturado_mes2' => '?float',
        'valor_faturado_mes3' => '?float',
        'valor_faturado_mes4' => '?float',
        'valor_faturado_mes5' => '?float',
        'valor_faturado_mes6' => '?float',
        'valor_faturado_mes7' => '?float',
        'total_escolas' => '?int',
        'total_alunos' => '?int',
        'total_cuidadores' => '?int',
        'total_horas_projetadas' => '?string',
        'total_horas_realizadas' => '?string',
        'receita_projetada' => '?float',
        'receita_efetuada' => '?float',
        'pagamentos_efetuados' => '?float',
        'resultado' => '?float',
        'resultado_percentual' => '?float',
    ];
}
