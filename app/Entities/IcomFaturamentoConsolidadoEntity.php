<?php

namespace App\Entities;

use App\Entities\Relations\IcomClienteTrait;
use App\Models\IcomFaturamentoAprovacaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_aprovacao
 * @property int $id_cliente
 * @property float|null $total_horas
 * @property float|null $valor_total
 * @property Time|null $data_validacao
 * @property Time|null $data_nova_validacao
 * @property Time|null $data_aprovacao
 * @property Time|null $data_faturado
 * @property null|string $assinatura_validador
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomFaturamentoAprovacaoEntity|array|null $faturamento_aprovacao
 */
class IcomFaturamentoConsolidadoEntity extends Entity
{
    use IcomClienteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_aprovacao' => 'int',
        'id_cliente' => 'int',
        'total_horas' => '?float',
        'valor_total' => '?float',
        'data_validacao' => '?datetime',
        'data_nova_validacao' => '?datetime',
        'data_aprovacao' => '?datetime',
        'data_faturado' => '?datetime',
        'assinatura_validador' => '?string',
    ];

    public function getFaturamentoAprovacao(): IcomFaturamentoAprovacaoEntity|array|null
    {
        return $this->id_aprovacao ? (new IcomFaturamentoAprovacaoModel)->find($this->id_aprovacao) : null;
    }
}
