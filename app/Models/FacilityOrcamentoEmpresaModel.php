<?php

namespace App\Models;

use App\Entities\FacilityOrcamentoEmpresaEntity;
use CodeIgniter\Model;

/**
 * @method FacilityOrcamentoEmpresaEntity|array|null|object find($id = null)
 * @method FacilityOrcamentoEmpresaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityOrcamentoEmpresaEntity|array|null|object first()
 */
class FacilityOrcamentoEmpresaModel extends Model
{
    protected $table            = 'facilities_orcamentos_empresas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityOrcamentoEmpresaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_orcamento',
        'id_fornecedor',
        'empresa_contratada',
        'preco',
        'frete',
        'desconto',
        'prazo_entrega',
        'validade_proposta',
        'contato',
        'telefone',
        'email',
        'status',
        'iq',
        'observacoes',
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
        'id_orcamento' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_fornecedor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'empresa_contratada' => ['required', 'integer', 'max_length[1]'],
        'preco' => ['decimal', 'max_length[10]'],
        'frete' => ['decimal', 'max_length[10]'],
        'desconto' => ['decimal', 'max_length[4]'],
        'prazo_entrega' => ['valid_date'],
        'validade_proposta' => ['valid_date'],
        'contato' => ['max_length[255]'],
        'telefone' => ['max_length[255]'],
        'email' => ['max_length[255]'],
        'status' => ['exact_length[2]'],
        'iq' => ['integer', 'max_length[1]'],
        'observacoes' => [],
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
