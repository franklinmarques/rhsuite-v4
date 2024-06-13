<?php

namespace App\Models;

use App\Entities\IcomFaturamentoSolicitacaoEntity;
use CodeIgniter\Model;

/**
 * @method IcomFaturamentoSolicitacaoEntity|array|null|object find($id = null)
 * @method IcomFaturamentoSolicitacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomFaturamentoSolicitacaoEntity|array|null|object first()
 */
class IcomFaturamentoSolicitacaoModel extends Model
{
    protected $table            = 'icom_faturamentos_solicitacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomFaturamentoSolicitacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cliente',
        'conta_corrente',
        'mes_referencia',
        'ano_referencia',
        'cnpj',
        'endereco',
        'telefone',
        'email',
        'contato',
        'email_secundario',
        'contato_secundario',
        'condicoes_pagamento',
        'centro_custo',
        'total_sessoes',
        'valor_total',
        'data_validacao',
        'valor_hora_contratado',
        'valor_minutos_excedidos',
        'qtde_horas_contratadas',
        'qtde_minutos_excedentes',
        'valor_faturamento_excedente',
        'assinatura_validador',
        'telefone_validador',
        'email_validador',
        'data_emissao',
        'assinatura',
        'observacoes',
        'bloqueado',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'conta_corrente' => ['max_length[255]'],
        'mes_referencia' => ['required', 'integer', 'max_length[2]'],
        'ano_referencia' => ['required', 'integer', 'max_length[4]'],
        'cnpj' => ['max_length[18]'],
        'endereco' => ['max_length[255]'],
        'telefone' => ['max_length[255]'],
        'email' => ['max_length[255]'],
        'contato' => ['max_length[255]'],
        'email_secundario' => ['max_length[255]'],
        'contato_secundario' => ['max_length[255]'],
        'condicoes_pagamento' => ['max_length[255]'],
        'centro_custo' => ['max_length[255]'],
        'total_sessoes' => ['required', 'integer', 'max_length[11]'],
        'valor_total' => ['required', 'decimal', 'max_length[10]'],
        'data_validacao' => ['valid_date'],
        'valor_hora_contratado' => ['decimal', 'max_length[10]'],
        'valor_minutos_excedidos' => ['decimal', 'max_length[10]'],
        'qtde_horas_contratadas' => ['decimal', 'max_length[10]'],
        'qtde_minutos_excedentes' => ['decimal', 'max_length[10]'],
        'valor_faturamento_excedente' => ['decimal', 'max_length[10]'],
        'assinatura_validador' => ['max_length[255]'],
        'telefone_validador' => ['max_length[255]'],
        'email_validador' => ['max_length[255]'],
        'data_emissao' => ['required', 'valid_date'],
        'assinatura' => ['max_length[255]'],
        'observacoes' => ['max_length[255]'],
        'bloqueado' => ['integer', 'max_length[1]'],
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
