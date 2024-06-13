<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int $mes
 * @property int $ano
 * @property string $unidade
 * @property int|null $qtde_dados
 * @property int|null $qtde_digitadores
 * @property int|null $qtde_dias_uteis
 * @property float|null $valor_receita
 * @property float|null $valor_custo_fixo
 * @property float|null $valor_custo_variavel
 * @property float|null $valor_custo_total
 * @property float|null $valor_resultado
 * @property float|null $resultado_percentual
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoFechamentoMensalEmtuEntity extends Entity
{
    use ServicoTerceirizadoAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'mes' => 'int',
        'ano' => 'int',
        'unidade' => 'string',
        'qtde_dados' => '?int',
        'qtde_digitadores' => '?int',
        'qtde_dias_uteis' => '?int',
        'valor_receita' => '?float',
        'valor_custo_fixo' => '?float',
        'valor_custo_variavel' => '?float',
        'valor_custo_total' => '?float',
        'valor_resultado' => '?float',
        'resultado_percentual' => '?float',
    ];
}
