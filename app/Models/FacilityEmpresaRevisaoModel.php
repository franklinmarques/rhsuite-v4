<?php

namespace App\Models;

use App\Entities\FacilityEmpresaRevisaoEntity;
use CodeIgniter\Model;

/**
 * @method FacilityEmpresaRevisaoEntity|array|null|object find($id = null)
 * @method FacilityEmpresaRevisaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityEmpresaRevisaoEntity|array|null|object first()
 */
class FacilityEmpresaRevisaoModel extends Model
{
    protected $table            = 'facilities_empresas_revisoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityEmpresaRevisaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_item',
        'nome',
        'tipo',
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
        'id_item' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[50]'],
        'tipo' => ['required', 'exact_length[1]'],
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
