<?php

namespace App\Models;

use App\Entities\CompraOrcamentoEntity;
use CodeIgniter\Model;

/**
 * @method CompraOrcamentoEntity|array|null|object find($id = null)
 * @method CompraOrcamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompraOrcamentoEntity|array|null|object first()
 */
class CompraOrcamentoModel extends Model
{
    protected $table            = 'compras_orcamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompraOrcamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_requisicao',
        'data',
        'tipo',
        'id_subtipo',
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
        'id_requisicao' => ['is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'tipo' => ['required', 'integer', 'max_length[1]'],
        'id_subtipo' => ['is_natural_no_zero', 'max_length[11]'],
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
