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
 * @property string $area
 * @property string $setor
 * @property int $ano
 * @property int $mes
 * @property int|null $dia_fechamento
 * @property null|string $contrato
 * @property null|string $descricao_servico
 * @property float|null $valor_servico
 * @property int|null $qtde_alocados_potenciais
 * @property int|null $qtde_alocados_ativos
 * @property int|null $turnover_reposicao
 * @property int|null $turnover_aumento_quadro
 * @property int|null $turnover_desligamento_empresa
 * @property int|null $turnover_desligamento_colaborador
 * @property null|string $observacoes
 * @property float|null $valor_projetado
 * @property float|null $valor_realizado
 * @property float $total_faltas
 * @property float $total_dias_cobertos
 * @property float $total_dias_descobertos
 * @property int|null $mes_bloqueado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoAlocacaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'depto' => 'string',
        'area' => 'string',
        'setor' => 'string',
        'ano' => 'int',
        'mes' => 'int-bool',
        'dia_fechamento' => '?int',
        'contrato' => '?string',
        'descricao_servico' => '?string',
        'valor_servico' => '?float',
        'qtde_alocados_potenciais' => '?int',
        'qtde_alocados_ativos' => '?int',
        'turnover_reposicao' => '?int',
        'turnover_aumento_quadro' => '?int',
        'turnover_desligamento_empresa' => '?int',
        'turnover_desligamento_colaborador' => '?int',
        'observacoes' => '?string',
        'valor_projetado' => '?float',
        'valor_realizado' => '?float',
        'total_faltas' => 'float',
        'total_dias_cobertos' => 'float',
        'total_dias_descobertos' => 'float',
        'mes_bloqueado' => '?int-bool',
    ];
}
