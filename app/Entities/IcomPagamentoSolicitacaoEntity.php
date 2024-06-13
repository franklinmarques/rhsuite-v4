<?php

namespace App\Entities;

use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_profissional_alocado
 * @property string $nota_fiscal
 * @property int $mes_referencia
 * @property int $ano_referencia
 * @property null|string $nome_solicitante
 * @property null|string $cnpj
 * @property null|string $centro_custo
 * @property int|null $id_depto_prestador
 * @property null|string $tipo_pagamento
 * @property int|null $total_sessoes
 * @property float|null $total_horas
 * @property float $valor_total
 * @property Time|null $data_validacao
 * @property null|string $assinatura_validador
 * @property Time $data_emissao
 * @property null|string $assinatura
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $profissional_alocado
 */
class IcomPagamentoSolicitacaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_profissional_alocado' => 'int',
        'nota_fiscal' => 'string',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'nome_solicitante' => '?string',
        'cnpj' => '?string',
        'centro_custo' => '?string',
        'id_depto_prestador' => '?int',
        'tipo_pagamento' => '?string',
        'total_sessoes' => '?int',
        'total_horas' => '?float',
        'valor_total' => 'float',
        'data_validacao' => '?datetime',
        'assinatura_validador' => '?string',
        'data_emissao' => 'datetime',
        'assinatura' => '?string',
    ];

    public function getProfissionalAlocado(): UsuarioEntity|array|null
    {
        return $this->id_profissional_alocado ? (new UsuarioModel)->find($this->id_profissional_alocado) : null;
    }
}
