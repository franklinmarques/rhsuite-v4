<?php

namespace App\Models;

use App\Entities\CompraRequisicaoOrcamentoEntity;
use CodeIgniter\Model;

/**
 * @method CompraRequisicaoOrcamentoEntity|array|null|object find($id = null)
 * @method CompraRequisicaoOrcamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompraRequisicaoOrcamentoEntity|array|null|object first()
 */
class CompraRequisicaoOrcamentoModel extends Model
{
    protected $table            = 'compras_requisicoes_orcamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompraRequisicaoOrcamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'status',
        'prioridade',
        'data_desejada',
        'data_abertura',
        'data_recebimento',
        'data_encerramento',
        'id_depto',
        'id_area',
        'id_setor',
        'id_requisitante',
        'itens_solicitados',
        'sugestao_fornecedor_preferencial',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'status' => ['required', 'max_length[4]'],
        'prioridade' => ['required', 'integer', 'max_length[11]'],
        'data_desejada' => ['valid_date'],
        'data_abertura' => ['required', 'valid_date'],
        'data_recebimento' => ['valid_date'],
        'data_encerramento' => ['valid_date'],
        'id_depto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_requisitante' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'itens_solicitados' => ['required'],
        'sugestao_fornecedor_preferencial' => [],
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
