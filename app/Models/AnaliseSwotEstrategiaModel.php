<?php

namespace App\Models;

use App\Entities\AnaliseSwotEstrategiaEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseSwotEstrategiaEntity|array|null|object find($id = null)
 * @method AnaliseSwotEstrategiaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseSwotEstrategiaEntity|array|null|object first()
 */
class AnaliseSwotEstrategiaModel extends Model
{
    protected $table            = 'analise_swot_estrategias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseSwotEstrategiaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_consolidacao',
        'estrategia',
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
        'id_consolidacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'estrategia' => ['required'],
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
