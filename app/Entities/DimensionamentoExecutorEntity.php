<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoCronoAnaliseTrait;
use App\Entities\Relations\DimensionamentoEquipeTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_crono_analise
 * @property string $tipo
 * @property int|null $id_equipe
 * @property int|null $status_apontamento_ativo
 * @property null|string $tipo_apuracao
 * @property int|null $nivel_apuracao
 * @property int|null $id_processo_apuracao
 * @property int|null $id_atividade_apuracao
 * @property int|null $id_etapa_apuracao
 * @property Time|null $data_inicio_apuracao
 * @property Time|null $data_termino_apuracao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoExecutorEntity extends Entity
{
    use DimensionamentoCronoAnaliseTrait, DimensionamentoEquipeTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_crono_analise' => 'int',
        'tipo' => 'string',
        'id_equipe' => '?int',
        'id_usuario' => '?int',
        'status_apontamento_ativo' => '?int-bool',
        'tipo_apuracao' => '?string',
        'nivel_apuracao' => '?int-bool',
        'id_processo_apuracao' => '?int',
        'id_atividade_apuracao' => '?int',
        'id_etapa_apuracao' => '?int',
        'data_inicio_apuracao' => '?datetime',
        'data_termino_apuracao' => '?datetime',
    ];
}
