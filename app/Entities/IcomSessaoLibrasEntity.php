<?php

namespace App\Entities;

use App\Entities\Relations\IcomClienteTrait;
use App\Entities\Relations\IcomProdutoTrait;
use App\Models\IcomContratoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_produto
 * @property int $id_cliente
 * @property int|null $codigo_contrato
 * @property Time $data_evento
 * @property int|null $id_recursao
 * @property int|null $tipo_recursao
 * @property Time|null $data_inicio_recursao
 * @property Time|null $data_termino_recursao
 * @property null|string $semanas_recursao
 * @property int|null $qtde_recursoes
 * @property Time $horario_inicio
 * @property Time $horario_termino
 * @property float $qtde_horas
 * @property null|string $titulo_evento
 * @property null|string $local_evento
 * @property null|string $requisitante_evento
 * @property float|null $valor_faturamento
 * @property float|null $valor_desconto
 * @property float|null $custo_operacional
 * @property float|null $custo_impostos
 * @property null|string $nota_fiscal_faturamento
 * @property int $id_depto_prestador_servico
 * @property int|null $id_profissional_alocado
 * @property float|null $valor_faturamento_profissional
 * @property float|null $valor_pagamento_profissional
 * @property null|string $nota_fiscal_pagamento
 * @property int $status
 * @property Time|null $data_criacao
 * @property Time|null $data_cancelamento
 * @property Time|null $horario_cancelamento
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomContratoEntity|array|null $contrato
 */
class IcomSessaoLibrasEntity extends Entity
{
    use IcomClienteTrait, IcomProdutoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_produto' => 'int',
        'id_cliente' => 'int',
        'codigo_contrato' => '?int',
        'data_evento' => 'datetime',
        'id_recursao' => '?int',
        'tipo_recursao' => '?int-bool',
        'data_inicio_recursao' => '?datetime',
        'data_termino_recursao' => '?datetime',
        'semanas_recursao' => '?string',
        'qtde_recursoes' => '?int',
        'horario_inicio' => 'datetime',
        'horario_termino' => 'datetime',
        'qtde_horas' => 'float',
        'titulo_evento' => '?string',
        'local_evento' => '?string',
        'requisitante_evento' => '?string',
        'valor_faturamento' => '?float',
        'valor_desconto' => '?float',
        'custo_operacional' => '?float',
        'custo_impostos' => '?float',
        'nota_fiscal_faturamento' => '?string',
        'id_depto_prestador_servico' => 'int',
        'id_profissional_alocado' => '?int',
        'valor_faturamento_profissional' => '?float',
        'valor_pagamento_profissional' => '?float',
        'nota_fiscal_pagamento' => '?string',
        'status' => 'int-bool',
        'data_criacao' => '?datetime',
        'data_cancelamento' => '?datetime',
        'horario_cancelamento' => '?datetime',
        'observacoes' => '?string',
    ];

    public function getContrato(): IcomContratoEntity|array|null
    {
        return $this->codigo_contrato ? (new IcomContratoModel)->find($this->codigo_contrato) : null;
    }
}
