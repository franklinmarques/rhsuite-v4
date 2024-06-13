<?php

namespace App\Models;

use App\Entities\FacilitySalaEntity;
use CodeIgniter\Model;

/**
 * @method FacilitySalaEntity|array|null|object find($id = null)
 * @method FacilitySalaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilitySalaEntity|array|null|object first()
 */
class FacilitySalaModel extends Model
{
    protected $table            = 'facilities_salas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilitySalaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_andar',
        'sala',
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
        'id_andar' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'sala' => ['required', 'max_length[40]'],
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
