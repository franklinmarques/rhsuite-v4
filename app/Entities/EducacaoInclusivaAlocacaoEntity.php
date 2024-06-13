<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $depto
 * @property int $id_diretoria
 * @property string $diretoria
 * @property int $id_supervisor
 * @property string $supervisor
 * @property string $municipio
 * @property string $coordenador
 * @property int $ano
 * @property int $semestre
 * @property int|null $id_ordem_servico
 * @property null|string $ordem_servico
 * @property int|null $congelar_mes1
 * @property int|null $congelar_mes2
 * @property int|null $congelar_mes3
 * @property int|null $congelar_mes4
 * @property int|null $congelar_mes5
 * @property int|null $congelar_mes6
 * @property int|null $congelar_mes7
 * @property int|null $pagamento_fracionado_mes1
 * @property int|null $pagamento_fracionado_mes2
 * @property int|null $pagamento_fracionado_mes3
 * @property int|null $pagamento_fracionado_mes4
 * @property int|null $pagamento_fracionado_mes5
 * @property int|null $pagamento_fracionado_mes6
 * @property int|null $pagamento_fracionado_mes7
 * @property int|null $medicao_liberada_mes1
 * @property int|null $medicao_liberada_mes2
 * @property int|null $medicao_liberada_mes3
 * @property int|null $medicao_liberada_mes4
 * @property int|null $medicao_liberada_mes5
 * @property int|null $medicao_liberada_mes6
 * @property int|null $medicao_liberada_mes7
 * @property int|null $dia_fechamento_mes1
 * @property int|null $dia_fechamento_mes2
 * @property int|null $dia_fechamento_mes3
 * @property int|null $dia_fechamento_mes4
 * @property int|null $dia_fechamento_mes5
 * @property int|null $dia_fechamento_mes6
 * @property int|null $dia_fechamento_mes7
 * @property null|string $saldo_mes1
 * @property null|string $saldo_mes2
 * @property null|string $saldo_mes3
 * @property null|string $saldo_mes4
 * @property null|string $saldo_mes5
 * @property null|string $saldo_mes6
 * @property null|string $saldo_mes7
 * @property null|string $saldo_acumulado_mes1
 * @property null|string $saldo_acumulado_mes2
 * @property null|string $saldo_acumulado_mes3
 * @property null|string $saldo_acumulado_mes4
 * @property null|string $saldo_acumulado_mes5
 * @property null|string $saldo_acumulado_mes6
 * @property null|string $saldo_acumulado_mes7
 * @property null|string $observacoes_mes1
 * @property null|string $observacoes_mes2
 * @property null|string $observacoes_mes3
 * @property null|string $observacoes_mes4
 * @property null|string $observacoes_mes5
 * @property null|string $observacoes_mes6
 * @property null|string $observacoes_mes7
 * @property null|string $total_horas_mes1
 * @property null|string $total_horas_mes2
 * @property null|string $total_horas_mes3
 * @property null|string $total_horas_mes4
 * @property null|string $total_horas_mes5
 * @property null|string $total_horas_mes6
 * @property null|string $total_horas_mes7
 * @property float|null $valor_faturado_mes1
 * @property float|null $valor_faturado_mes2
 * @property float|null $valor_faturado_mes3
 * @property float|null $valor_faturado_mes4
 * @property float|null $valor_faturado_mes5
 * @property float|null $valor_faturado_mes6
 * @property float|null $valor_faturado_mes7
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaAlocacaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'depto' => 'string',
        'id_diretoria' => 'int',
        'diretoria' => 'string',
        'id_supervisor' => 'int',
        'supervisor' => 'string',
        'municipio' => 'string',
        'coordenador' => 'string',
        'ano' => 'int',
        'semestre' => 'int-bool',
        'id_ordem_servico' => '?int',
        'ordem_servico' => '?string',
        'congelar_mes1' => '?int-bool',
        'congelar_mes2' => '?int-bool',
        'congelar_mes3' => '?int-bool',
        'congelar_mes4' => '?int-bool',
        'congelar_mes5' => '?int-bool',
        'congelar_mes6' => '?int-bool',
        'congelar_mes7' => '?int-bool',
        'pagamento_fracionado_mes1' => '?int-bool',
        'pagamento_fracionado_mes2' => '?int-bool',
        'pagamento_fracionado_mes3' => '?int-bool',
        'pagamento_fracionado_mes4' => '?int-bool',
        'pagamento_fracionado_mes5' => '?int-bool',
        'pagamento_fracionado_mes6' => '?int-bool',
        'pagamento_fracionado_mes7' => '?int-bool',
        'medicao_liberada_mes1' => '?int-bool',
        'medicao_liberada_mes2' => '?int-bool',
        'medicao_liberada_mes3' => '?int-bool',
        'medicao_liberada_mes4' => '?int-bool',
        'medicao_liberada_mes5' => '?int-bool',
        'medicao_liberada_mes6' => '?int-bool',
        'medicao_liberada_mes7' => '?int-bool',
        'dia_fechamento_mes1' => '?int',
        'dia_fechamento_mes2' => '?int',
        'dia_fechamento_mes3' => '?int',
        'dia_fechamento_mes4' => '?int',
        'dia_fechamento_mes5' => '?int',
        'dia_fechamento_mes6' => '?int',
        'dia_fechamento_mes7' => '?int',
        'saldo_mes1' => '?string',
        'saldo_mes2' => '?string',
        'saldo_mes3' => '?string',
        'saldo_mes4' => '?string',
        'saldo_mes5' => '?string',
        'saldo_mes6' => '?string',
        'saldo_mes7' => '?string',
        'saldo_acumulado_mes1' => '?string',
        'saldo_acumulado_mes2' => '?string',
        'saldo_acumulado_mes3' => '?string',
        'saldo_acumulado_mes4' => '?string',
        'saldo_acumulado_mes5' => '?string',
        'saldo_acumulado_mes6' => '?string',
        'saldo_acumulado_mes7' => '?string',
        'observacoes_mes1' => '?string',
        'observacoes_mes2' => '?string',
        'observacoes_mes3' => '?string',
        'observacoes_mes4' => '?string',
        'observacoes_mes5' => '?string',
        'observacoes_mes6' => '?string',
        'observacoes_mes7' => '?string',
        'total_horas_mes1' => '?string',
        'total_horas_mes2' => '?string',
        'total_horas_mes3' => '?string',
        'total_horas_mes4' => '?string',
        'total_horas_mes5' => '?string',
        'total_horas_mes6' => '?string',
        'total_horas_mes7' => '?string',
        'valor_faturado_mes1' => '?float',
        'valor_faturado_mes2' => '?float',
        'valor_faturado_mes3' => '?float',
        'valor_faturado_mes4' => '?float',
        'valor_faturado_mes5' => '?float',
        'valor_faturado_mes6' => '?float',
        'valor_faturado_mes7' => '?float',
    ];
}
