<?php

namespace App\Entities;

use App\Entities\Relations\IcomAlocadoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property Time $data
 * @property string $tipo_evento
 * @property null|string $modo_acesso
 * @property null|string $tipo_evento_entrada
 * @property null|string $tipo_evento_saida
 * @property int|null $folga
 * @property int|null $horario_especial
 * @property int|null $horario_fracionado
 * @property Time|null $horario_entrada_especial
 * @property Time|null $horario_saida_especial
 * @property Time|null $qtde_horas_diarias
 * @property Time|null $qtde_minutos_folga
 * @property Time|null $horario_entrada_especial_2
 * @property Time|null $horario_saida_especial_2
 * @property Time|null $qtde_horas_diarias_2
 * @property Time|null $qtde_minutos_folga_2
 * @property Time|null $horario_entrada_especial_3
 * @property Time|null $horario_saida_especial_3
 * @property Time|null $qtde_horas_diarias_3
 * @property Time|null $qtde_minutos_folga_3
 * @property Time|null $horario_entrada
 * @property Time|null $horario_intervalo
 * @property Time|null $horario_retorno
 * @property Time|null $horario_saida
 * @property Time|null $hora_extra
 * @property Time|null $desconto_folha
 * @property Time|null $desconto_folha_saida
 * @property Time|null $credito_folha
 * @property Time|null $banco_horas
 * @property Time|null $saldo_banco_horas
 * @property Time|null $saida_banco_horas
 * @property null|string $observacoes
 * @property null|string $tipo_evento_2
 * @property null|string $modo_acesso_2
 * @property null|string $tipo_evento_entrada_2
 * @property null|string $tipo_evento_saida_2
 * @property Time|null $horario_entrada_2
 * @property Time|null $horario_intervalo_2
 * @property Time|null $horario_retorno_2
 * @property Time|null $horario_saida_2
 * @property Time|null $desconto_folha_2
 * @property Time|null $desconto_folha_saida_2
 * @property Time|null $credito_folha_2
 * @property Time|null $saldo_banco_horas_2
 * @property Time|null $saida_banco_horas_2
 * @property null|string $observacoes_2
 * @property null|string $tipo_evento_3
 * @property null|string $modo_acesso_3
 * @property null|string $tipo_evento_entrada_3
 * @property null|string $tipo_evento_saida_3
 * @property Time|null $horario_entrada_3
 * @property Time|null $horario_intervalo_3
 * @property Time|null $horario_retorno_3
 * @property Time|null $horario_saida_3
 * @property Time|null $desconto_folha_3
 * @property Time|null $desconto_folha_saida_3
 * @property Time|null $credito_folha_3
 * @property Time|null $saldo_banco_horas_3
 * @property Time|null $saida_banco_horas_3
 * @property null|string $observacoes_3
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomApontamentoEntity extends Entity
{
    use IcomAlocadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'datetime',
        'tipo_evento' => 'string',
        'modo_acesso' => '?string',
        'tipo_evento_entrada' => '?string',
        'tipo_evento_saida' => '?string',
        'folga' => '?int-bool',
        'horario_especial' => '?int-bool',
        'horario_fracionado' => '?int-bool',
        'horario_entrada_especial' => '?datetime',
        'horario_saida_especial' => '?datetime',
        'qtde_horas_diarias' => '?datetime',
        'qtde_minutos_folga' => '?datetime',
        'horario_entrada_especial_2' => '?datetime',
        'horario_saida_especial_2' => '?datetime',
        'qtde_horas_diarias_2' => '?datetime',
        'qtde_minutos_folga_2' => '?datetime',
        'horario_entrada_especial_3' => '?datetime',
        'horario_saida_especial_3' => '?datetime',
        'qtde_horas_diarias_3' => '?datetime',
        'qtde_minutos_folga_3' => '?datetime',
        'horario_entrada' => '?datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => '?datetime',
        'hora_extra' => '?datetime',
        'desconto_folha' => '?datetime',
        'desconto_folha_saida' => '?datetime',
        'credito_folha' => '?datetime',
        'banco_horas' => '?datetime',
        'saldo_banco_horas' => '?datetime',
        'saida_banco_horas' => '?datetime',
        'observacoes' => '?string',
        'tipo_evento_2' => '?string',
        'modo_acesso_2' => '?string',
        'tipo_evento_entrada_2' => '?string',
        'tipo_evento_saida_2' => '?string',
        'horario_entrada_2' => '?datetime',
        'horario_intervalo_2' => '?datetime',
        'horario_retorno_2' => '?datetime',
        'horario_saida_2' => '?datetime',
        'desconto_folha_2' => '?datetime',
        'desconto_folha_saida_2' => '?datetime',
        'credito_folha_2' => '?datetime',
        'saldo_banco_horas_2' => '?datetime',
        'saida_banco_horas_2' => '?datetime',
        'observacoes_2' => '?string',
        'tipo_evento_3' => '?string',
        'modo_acesso_3' => '?string',
        'tipo_evento_entrada_3' => '?string',
        'tipo_evento_saida_3' => '?string',
        'horario_entrada_3' => '?datetime',
        'horario_intervalo_3' => '?datetime',
        'horario_retorno_3' => '?datetime',
        'horario_saida_3' => '?datetime',
        'desconto_folha_3' => '?datetime',
        'desconto_folha_saida_3' => '?datetime',
        'credito_folha_3' => '?datetime',
        'saldo_banco_horas_3' => '?datetime',
        'saida_banco_horas_3' => '?datetime',
        'observacoes_3' => '?string',
    ];
}
