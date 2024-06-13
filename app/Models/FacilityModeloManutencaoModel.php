<?php

namespace App\Models;

use App\Entities\FacilityModeloManutencaoEntity;
use CodeIgniter\Model;

/**
 * @method FacilityModeloManutencaoEntity|array|null|object find($id = null)
 * @method FacilityModeloManutencaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityModeloManutencaoEntity|array|null|object first()
 */
class FacilityModeloManutencaoModel extends Model
{
    protected $table            = 'facilities_modelos_manutencoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityModeloManutencaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_modelo',
        'id_manutencao',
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
        'id_manutencao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
