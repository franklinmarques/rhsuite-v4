<?php

namespace App\Models;

use App\Entities\IcomPropostaEntity;
use CodeIgniter\Model;

/**
 * @method IcomPropostaEntity|array|null|object find($id = null)
 * @method IcomPropostaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomPropostaEntity|array|null|object first()
 */
class IcomPropostaModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_propostas';
    protected $primaryKey       = 'codigo';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomPropostaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'codigo',
        'id_cliente',
        'id_setor',
        'codigo_alfa',
        'descricao',
        'tipo',
        'id_produto',
        'id_modelo_proposta',
        'descricao_abertura',
        'descricao_objeto',
        'descricao_complemento',
        'descricao_condicoes_pagamento',
        'quantidade_horas',
        'data_evento',
        'local_evento',
        'data_entrega',
        'probabilidade_fechamento',
        'valor',
        'status',
        'custo_produto_servico',
        'custo_administrativo',
        'impostos',
        'margem_liquida',
        'margem_liquida_percentual',
        'detalhes',
        'arquivo',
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
        'codigo' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'codigo_alfa' => ['max_length[25]'],
        'descricao' => ['required', 'max_length[255]'],
        'tipo' => ['exact_length[1]'],
        'id_produto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_modelo_proposta' => ['is_natural_no_zero', 'max_length[11]'],
        'descricao_abertura' => ['max_length[65535]'],
        'descricao_objeto' => ['max_length[65535]'],
        'descricao_complemento' => ['max_length[65535]'],
        'descricao_condicoes_pagamento' => ['max_length[65535]'],
        'quantidade_horas' => ['decimal', 'max_length[10]'],
        'data_evento' => ['valid_date'],
        'local_evento' => ['max_length[255]'],
        'data_entrega' => ['required', 'valid_date'],
        'probabilidade_fechamento' => ['integer', 'max_length[3]'],
        'valor' => ['required', 'decimal', 'max_length[10]'],
        'status' => ['required', 'exact_length[1]'],
        'custo_produto_servico' => ['decimal', 'max_length[10]'],
        'custo_administrativo' => ['decimal', 'max_length[10]'],
        'impostos' => ['decimal', 'max_length[10]'],
        'margem_liquida' => ['decimal', 'max_length[10]'],
        'margem_liquida_percentual' => ['integer', 'max_length[3]'],
        'detalhes' => ['max_length[65535]'],
        'arquivo' => ['max_length[255]', 'mime_in[arquivo,application/pdf]'],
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
