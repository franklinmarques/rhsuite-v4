<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoEtapaTrait;
use App\Entities\Relations\DimensionamentoExecutorTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_executor
 * @property int $id_etapa
 * @property float $tempo_inicio
 * @property float $tempo_termino
 * @property float|null $tempo_gasto
 * @property float|null $quantidade
 * @property float|null $tempo_unidade
 * @property float|null $indice_mao_obra
 * @property int|null $complexidade
 * @property int|null $tipo_item
 * @property int $medicao_calculada
 * @property float|null $valor_min_calculado
 * @property float|null $valor_medio_calculado
 * @property float|null $valor_max_calculado
 * @property float|null $mao_obra_min_calculada
 * @property float|null $mao_obra_media_calculada
 * @property float|null $mao_obra_max_calculada
 * @property int $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoMedicaoEntity extends Entity
{
    use DimensionamentoEtapaTrait, DimensionamentoExecutorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_executor' => 'int',
        'id_etapa' => 'int',
        'tempo_inicio' => 'float',
        'tempo_termino' => 'float',
        'tempo_gasto' => '?float',
        'quantidade' => '?float',
        'tempo_unidade' => '?float',
        'indice_mao_obra' => '?float',
        'complexidade' => '?int',
        'tipo_item' => '?int',
        'medicao_calculada' => 'int-bool',
        'valor_min_calculado' => '?float',
        'valor_medio_calculado' => '?float',
        'valor_max_calculado' => '?float',
        'mao_obra_min_calculada' => '?float',
        'mao_obra_media_calculada' => '?float',
        'mao_obra_max_calculada' => '?float',
        'status' => 'int-bool',
    ];
}
