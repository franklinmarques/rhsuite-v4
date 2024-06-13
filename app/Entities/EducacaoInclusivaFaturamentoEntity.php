<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocacaoTrait;
use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $id_escola
 * @property string $escola
 * @property string $cargo
 * @property string $funcao
 * @property Time|null $data_envio_solicitacao_mes1
 * @property Time|null $data_envio_solicitacao_mes2
 * @property Time|null $data_envio_solicitacao_mes3
 * @property Time|null $data_envio_solicitacao_mes4
 * @property Time|null $data_envio_solicitacao_mes5
 * @property Time|null $data_envio_solicitacao_mes6
 * @property Time|null $data_envio_solicitacao_mes7
 * @property Time|null $data_envio_solicitacao_sub1
 * @property Time|null $data_envio_solicitacao_sub2
 * @property Time|null $data_aprovacao_mes1
 * @property Time|null $data_aprovacao_mes2
 * @property Time|null $data_aprovacao_mes3
 * @property Time|null $data_aprovacao_mes4
 * @property Time|null $data_aprovacao_mes5
 * @property Time|null $data_aprovacao_mes6
 * @property Time|null $data_aprovacao_mes7
 * @property Time|null $data_aprovacao_sub1
 * @property Time|null $data_aprovacao_sub2
 * @property Time|null $data_impressao_mes1
 * @property Time|null $data_impressao_mes2
 * @property Time|null $data_impressao_mes3
 * @property Time|null $data_impressao_mes4
 * @property Time|null $data_impressao_mes5
 * @property Time|null $data_impressao_mes6
 * @property Time|null $data_impressao_mes7
 * @property Time|null $data_impressao_sub1
 * @property Time|null $data_impressao_sub2
 * @property Time|null $horas_descontadas_mes1
 * @property Time|null $horas_descontadas_mes2
 * @property Time|null $horas_descontadas_mes3
 * @property Time|null $horas_descontadas_mes4
 * @property Time|null $horas_descontadas_mes5
 * @property Time|null $horas_descontadas_mes6
 * @property Time|null $horas_descontadas_mes7
 * @property Time|null $horas_descontadas_sub1
 * @property Time|null $horas_descontadas_sub2
 * @property null|string $observacoes_mes1
 * @property null|string $observacoes_mes2
 * @property null|string $observacoes_mes3
 * @property null|string $observacoes_mes4
 * @property null|string $observacoes_mes5
 * @property null|string $observacoes_mes6
 * @property null|string $observacoes_mes7
 * @property null|string $observacoes_sub1
 * @property null|string $observacoes_sub2
 * @property int|null $preservar_edicao_mes1
 * @property int|null $preservar_edicao_mes2
 * @property int|null $preservar_edicao_mes3
 * @property int|null $preservar_edicao_mes4
 * @property int|null $preservar_edicao_mes5
 * @property int|null $preservar_edicao_mes6
 * @property int|null $preservar_edicao_mes7
 * @property int|null $preservar_edicao_sub1
 * @property int|null $preservar_edicao_sub2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaFaturamentoEntity extends Entity
{
    use EducacaoInclusivaAlocacaoTrait, EducacaoInclusivaEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_escola' => '?int',
        'escola' => 'string',
        'cargo' => 'string',
        'funcao' => 'string',
        'data_envio_solicitacao_mes1' => '?datetime',
        'data_envio_solicitacao_mes2' => '?datetime',
        'data_envio_solicitacao_mes3' => '?datetime',
        'data_envio_solicitacao_mes4' => '?datetime',
        'data_envio_solicitacao_mes5' => '?datetime',
        'data_envio_solicitacao_mes6' => '?datetime',
        'data_envio_solicitacao_mes7' => '?datetime',
        'data_envio_solicitacao_sub1' => '?datetime',
        'data_envio_solicitacao_sub2' => '?datetime',
        'data_aprovacao_mes1' => '?datetime',
        'data_aprovacao_mes2' => '?datetime',
        'data_aprovacao_mes3' => '?datetime',
        'data_aprovacao_mes4' => '?datetime',
        'data_aprovacao_mes5' => '?datetime',
        'data_aprovacao_mes6' => '?datetime',
        'data_aprovacao_mes7' => '?datetime',
        'data_aprovacao_sub1' => '?datetime',
        'data_aprovacao_sub2' => '?datetime',
        'data_impressao_mes1' => '?datetime',
        'data_impressao_mes2' => '?datetime',
        'data_impressao_mes3' => '?datetime',
        'data_impressao_mes4' => '?datetime',
        'data_impressao_mes5' => '?datetime',
        'data_impressao_mes6' => '?datetime',
        'data_impressao_mes7' => '?datetime',
        'data_impressao_sub1' => '?datetime',
        'data_impressao_sub2' => '?datetime',
        'horas_descontadas_mes1' => '?datetime',
        'horas_descontadas_mes2' => '?datetime',
        'horas_descontadas_mes3' => '?datetime',
        'horas_descontadas_mes4' => '?datetime',
        'horas_descontadas_mes5' => '?datetime',
        'horas_descontadas_mes6' => '?datetime',
        'horas_descontadas_mes7' => '?datetime',
        'horas_descontadas_sub1' => '?datetime',
        'horas_descontadas_sub2' => '?datetime',
        'observacoes_mes1' => '?string',
        'observacoes_mes2' => '?string',
        'observacoes_mes3' => '?string',
        'observacoes_mes4' => '?string',
        'observacoes_mes5' => '?string',
        'observacoes_mes6' => '?string',
        'observacoes_mes7' => '?string',
        'observacoes_sub1' => '?string',
        'observacoes_sub2' => '?string',
        'preservar_edicao_mes1' => '?int-bool',
        'preservar_edicao_mes2' => '?int-bool',
        'preservar_edicao_mes3' => '?int-bool',
        'preservar_edicao_mes4' => '?int-bool',
        'preservar_edicao_mes5' => '?int-bool',
        'preservar_edicao_mes6' => '?int-bool',
        'preservar_edicao_mes7' => '?int-bool',
        'preservar_edicao_sub1' => '?int-bool',
        'preservar_edicao_sub2' => '?int-bool',
    ];
}
