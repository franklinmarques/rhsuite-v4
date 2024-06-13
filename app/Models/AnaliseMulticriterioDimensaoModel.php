<?php

namespace App\Models;

use App\Entities\AnaliseMulticriterioDimensaoEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseMulticriterioDimensaoEntity|array|null|object find($id = null)
 * @method AnaliseMulticriterioDimensaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseMulticriterioDimensaoEntity|array|null|object first()
 */
class AnaliseMulticriterioDimensaoModel extends Model
{
    protected $table            = 'analise_multicriterios_dimensoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseMulticriterioDimensaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'nome',
        'descricao',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'descricao' => [],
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
