<?php

namespace App\Models;

use App\Entities\AnaliseSwotConsolidacaoEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseSwotConsolidacaoEntity|array|null|object find($id = null)
 * @method AnaliseSwotConsolidacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseSwotConsolidacaoEntity|array|null|object first()
 */
class AnaliseSwotConsolidacaoModel extends Model
{
    protected $table            = 'analise_swot_consolidacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseSwotConsolidacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'id_ambiente_externo',
        'id_ambiente_interno',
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
        'id_ambiente_externo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_ambiente_interno' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
