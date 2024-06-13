<?php

namespace App\Entities;

use App\Entities\Relations\IcomClienteTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property null|string $conta_corrente
 * @property int $mes_referencia
 * @property int $ano_referencia
 * @property null|string $cnpj
 * @property null|string $endereco
 * @property null|string $telefone
 * @property null|string $email
 * @property null|string $contato
 * @property null|string $email_secundario
 * @property null|string $contato_secundario
 * @property null|string $condicoes_pagamento
 * @property null|string $centro_custo
 * @property int $total_sessoes
 * @property float $valor_total
 * @property Time|null $data_validacao
 * @property float|null $valor_hora_contratado
 * @property float|null $valor_minutos_excedidos
 * @property float|null $qtde_horas_contratadas
 * @property float|null $qtde_minutos_excedentes
 * @property float|null $valor_faturamento_excedente
 * @property null|string $assinatura_validador
 * @property null|string $telefone_validador
 * @property null|string $email_validador
 * @property Time $data_emissao
 * @property null|string $assinatura
 * @property null|string $observacoes
 * @property int|null $bloqueado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomFaturamentoSolicitacaoEntity extends Entity
{
    use IcomClienteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'conta_corrente' => '?string',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'cnpj' => '?string',
        'endereco' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'contato' => '?string',
        'email_secundario' => '?string',
        'contato_secundario' => '?string',
        'condicoes_pagamento' => '?string',
        'centro_custo' => '?string',
        'total_sessoes' => 'int',
        'valor_total' => 'float',
        'data_validacao' => '?datetime',
        'valor_hora_contratado' => '?float',
        'valor_minutos_excedidos' => '?float',
        'qtde_horas_contratadas' => '?float',
        'qtde_minutos_excedentes' => '?float',
        'valor_faturamento_excedente' => '?float',
        'assinatura_validador' => '?string',
        'telefone_validador' => '?string',
        'email_validador' => '?string',
        'data_emissao' => 'datetime',
        'assinatura' => '?string',
        'observacoes' => '?string',
        'bloqueado' => '?int-bool',
    ];
}
