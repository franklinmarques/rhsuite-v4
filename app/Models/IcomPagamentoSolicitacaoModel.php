<?php

namespace App\Models;

use App\Entities\IcomPagamentoSolicitacaoEntity;
use CodeIgniter\Model;

/**
 * @method IcomPagamentoSolicitacaoEntity|array|null|object find($id = null)
 * @method IcomPagamentoSolicitacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomPagamentoSolicitacaoEntity|array|null|object first()
 */
class IcomPagamentoSolicitacaoModel extends Model
{
    protected $table            = 'icom_pagamentos_solicitacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomPagamentoSolicitacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_profissional_alocado',
        'nota_fiscal',
        'mes_referencia',
        'ano_referencia',
        'nome_solicitante',
        'cnpj',
        'centro_custo',
        'id_depto_prestador',
        'tipo_pagamento',
        'total_sessoes',
        'total_horas',
        'valor_total',
        'data_validacao',
        'assinatura_validador',
        'data_emissao',
        'assinatura',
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
        'id_profissional_alocado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nota_fiscal' => ['required', 'max_length[255]'],
        'mes_referencia' => ['required', 'integer', 'max_length[2]'],
        'ano_referencia' => ['required', 'integer', 'max_length[4]'],
        'nome_solicitante' => ['string', 'max_length[255]'],
        'cnpj' => ['max_length[18]'],
        'centro_custo' => ['max_length[255]'],
        'id_depto_prestador' => ['is_natural_no_zero', 'max_length[11]'],
        'tipo_pagamento' => ['exact_length[1]'],
        'total_sessoes' => ['integer', 'max_length[11]'],
        'total_horas' => ['decimal', 'max_length[10]'],
        'valor_total' => ['required', 'decimal', 'max_length[10]'],
        'data_validacao' => ['valid_date'],
        'assinatura_validador' => ['max_length[255]'],
        'data_emissao' => ['required', 'valid_date'],
        'assinatura' => ['max_length[255]'],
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
