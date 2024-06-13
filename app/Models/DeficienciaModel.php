<?php

namespace App\Models;

use App\Entities\DeficienciaEntity;
use CodeIgniter\Model;

/**
 * @method DeficienciaEntity|array|null|object find($id = null)
 * @method DeficienciaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DeficienciaEntity|array|null|object first()
 */
class DeficienciaModel extends Model
{
    protected $table            = 'deficiencias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DeficienciaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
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
        'tipo' => ['required', 'max_length[50]'],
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
