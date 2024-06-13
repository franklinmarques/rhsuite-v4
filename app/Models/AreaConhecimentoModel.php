<?php

namespace App\Models;

use App\Entities\AreaConhecimentoEntity;
use CodeIgniter\Model;

/**
 * @method AreaConhecimentoEntity|array|null|object find($id = null)
 * @method AreaConhecimentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AreaConhecimentoEntity|array|null|object first()
 */
class AreaConhecimentoModel extends Model
{
    protected $table            = 'areaconhecimento';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AreaConhecimentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'Id',
        'area_conhecimento',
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
        'Id' => ['required', 'is_natural_no_zero', 'is_unique', 'integer', 'max_length[11]'],
        'area_conhecimento' => ['max_length[255]'],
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
