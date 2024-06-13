<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $total_colaboradores_contratados
 * @property int|null $total_colaboradores_ativos
 * @property int|null $visitas_projetadas
 * @property int|null $visitas_realizadas
 * @property int|null $visitas_porcentagem
 * @property int|null $visitas_total_horas
 * @property float|null $balanco_valor_projetado
 * @property float|null $balanco_glosas
 * @property float|null $balanco_valor_glosa
 * @property float|null $balanco_porcentagem
 * @property int|null $turnover_admissoes
 * @property int|null $turnover_demissoes
 * @property int|null $turnover_desligamentos
 * @property int|null $atendimentos_total_mes
 * @property int|null $atendimentos_media_diaria
 * @property int|null $pendencias_total_informada
 * @property int|null $pendencias_aguardando_tratativa
 * @property int|null $pendencias_parcialmente_resolvidas
 * @property int|null $pendencias_resolvidas
 * @property int|null $pendencias_resolvidas_atendimentos
 * @property int|null $monitoria_media_equipe
 * @property Time|null $indicadores_operacionais_tma
 * @property Time|null $indicadores_operacionais_tme
 * @property Time|null $indicadores_operacionais_ociosidade
 * @property int|null $avaliacoes_atendimento
 * @property int|null $avaliacoes_atendimento_otimos
 * @property int|null $avaliacoes_atendimento_bons
 * @property int|null $avaliacoes_atendimento_regulares
 * @property int|null $avaliacoes_atendimento_ruins
 * @property int|null $solicitacoes
 * @property int|null $solicitacoes_atendidas
 * @property int|null $solicitacoes_nao_atendidas
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoAlocacaoObservacaoEntity extends Entity
{
    use ServicoTerceirizadoAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'total_colaboradores_contratados' => '?int',
        'total_colaboradores_ativos' => '?int',
        'visitas_projetadas' => '?int',
        'visitas_realizadas' => '?int',
        'visitas_porcentagem' => '?int',
        'visitas_total_horas' => '?int',
        'balanco_valor_projetado' => '?float',
        'balanco_glosas' => '?float',
        'balanco_valor_glosa' => '?float',
        'balanco_porcentagem' => '?float',
        'turnover_admissoes' => '?int',
        'turnover_demissoes' => '?int',
        'turnover_desligamentos' => '?int',
        'atendimentos_total_mes' => '?int',
        'atendimentos_media_diaria' => '?int',
        'pendencias_total_informada' => '?int',
        'pendencias_aguardando_tratativa' => '?int',
        'pendencias_parcialmente_resolvidas' => '?int',
        'pendencias_resolvidas' => '?int',
        'pendencias_resolvidas_atendimentos' => '?int',
        'monitoria_media_equipe' => '?int',
        'indicadores_operacionais_tma' => '?datetime',
        'indicadores_operacionais_tme' => '?datetime',
        'indicadores_operacionais_ociosidade' => '?datetime',
        'avaliacoes_atendimento' => '?int',
        'avaliacoes_atendimento_otimos' => '?int',
        'avaliacoes_atendimento_bons' => '?int',
        'avaliacoes_atendimento_regulares' => '?int',
        'avaliacoes_atendimento_ruins' => '?int',
        'solicitacoes' => '?int',
        'solicitacoes_atendidas' => '?int',
        'solicitacoes_nao_atendidas' => '?int',
        'observacoes' => '?string',
    ];
}
