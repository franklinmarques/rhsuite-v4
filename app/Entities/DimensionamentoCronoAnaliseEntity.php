<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoProcessoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property int|null $id_processo
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property null|string $status
 * @property null|string $base_tempo
 * @property null|string $unidade_producao
 * @property Time|null $data_inicio_apuracao
 * @property Time|null $data_termino_apuracao
 * @property null|string $tipo_apuracao
 * @property int|null $nivel_apuracao
 * @property int|null $id_processo_apuracao
 * @property int|null $id_atividade_apuracao
 * @property int|null $id_etapa_apuracao
 * @property int|null $status_apontamento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class DimensionamentoCronoAnaliseEntity extends Entity
{
    use DimensionamentoProcessoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_processo' => '?int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'status' => '?string',
        'base_tempo' => '?string',
        'unidade_producao' => '?string',
        'data_inicio_apuracao' => '?datetime',
        'data_termino_apuracao' => '?datetime',
        'tipo_apuracao' => '?string',
        'nivel_apuracao' => '?int-bool',
        'id_processo_apuracao' => '?int',
        'id_atividade_apuracao' => '?int',
        'id_etapa_apuracao' => '?int',
        'status_apontamento' => '?int-bool',
    ];
}
