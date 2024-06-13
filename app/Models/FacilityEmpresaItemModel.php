<?php

namespace App\Models;

use App\Entities\FacilityEmpresaItemEntity;
use CodeIgniter\Model;

/**
 * @method FacilityEmpresaItemEntity|array|null|object find($id = null)
 * @method FacilityEmpresaItemEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityEmpresaItemEntity|array|null|object first()
 */
class FacilityEmpresaItemModel extends Model
{
    protected $table            = 'facilities_empresas_itens';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityEmpresaItemEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_facility_empresa',
        'nome',
        'ativo',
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
        'id_facility_empresa' => ['is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[50]'],
        'ativo' => ['required', 'integer', 'max_length[1]'],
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
