<?php

namespace App\Models;

use App\Entities\FacilityModeloVistoriaEntity;
use CodeIgniter\Model;

/**
 * @method FacilityModeloVistoriaEntity|array|null|object find($id = null)
 * @method FacilityModeloVistoriaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityModeloVistoriaEntity|array|null|object first()
 */
class FacilityModeloVistoriaModel extends Model
{
    protected $table            = 'facilities_modelos_vistorias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityModeloVistoriaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_modelo',
        'id_vistoria',
        'status',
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
        'id_modelo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_vistoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'status' => ['integer', 'max_length[1]'],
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
