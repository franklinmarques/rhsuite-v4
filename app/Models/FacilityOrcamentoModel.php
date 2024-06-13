<?php

namespace App\Models;

use App\Entities\FacilityOrcamentoEntity;
use CodeIgniter\Model;

/**
 * @method FacilityOrcamentoEntity|array|null|object find($id = null)
 * @method FacilityOrcamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityOrcamentoEntity|array|null|object first()
 */
class FacilityOrcamentoModel extends Model
{
    protected $table            = 'facilities_orcamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityOrcamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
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
