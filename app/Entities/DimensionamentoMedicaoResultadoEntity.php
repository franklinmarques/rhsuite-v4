<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoAtividadeTrait;
use App\Entities\Relations\DimensionamentoCronoAnaliseTrait;
use App\Entities\Relations\DimensionamentoEtapaTrait;
use App\Entities\Relations\DimensionamentoExecutorTrait;
use App\Entities\Relations\DimensionamentoProcessoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_usuario
 * @property int $id_crono_analise
 * @property int $id_executor
 * @property int|null $id_processo
 * @property int|null $id_atividade
 * @property int|null $id_etapa
 * @property int|null $grau_complexidade
 * @property int|null $tamanho_item
 * @property float $soma_menor
 * @property float $soma_media
 * @property float $soma_maior
 * @property float $mao_obra_menor
 * @property float $mao_obra_media
 * @property float $mao_obra_maior
 * @property Time $data_cadastro
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoMedicaoResultadoEntity extends Entity
{
    use DimensionamentoAtividadeTrait,
        DimensionamentoCronoAnaliseTrait,
        DimensionamentoEtapaTrait,
        DimensionamentoExecutorTrait,
        DimensionamentoProcessoTrait,
        UsuarioEmpresaTrait,
        UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => 'int',
        'id_crono_analise' => 'int',
        'id_executor' => 'int',
        'id_processo' => '?int',
        'id_atividade' => '?int',
        'id_etapa' => '?int',
        'grau_complexidade' => '?int-bool',
        'tamanho_item' => '?int-bool',
        'soma_menor' => 'float',
        'soma_media' => 'float',
        'soma_maior' => 'float',
        'mao_obra_menor' => 'float',
        'mao_obra_media' => 'float',
        'mao_obra_maior' => 'float',
        'data_cadastro' => 'datetime',
    ];
}
