<?php

namespace App\Models;

use App\Entities\AnaliseSwotDimensaoEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseSwotDimensaoEntity|array|null|object find($id = null)
 * @method AnaliseSwotDimensaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseSwotDimensaoEntity|array|null|object first()
 */
class AnaliseSwotDimensaoModel extends Model
{
    protected $table            = 'analise_swot_dimensoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseSwotDimensaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'tipo_ambiente',
        'avaliacao',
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
        'id_analise' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo_ambiente' => ['required', 'exact_length[1]'],
        'avaliacao' => ['required'],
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
