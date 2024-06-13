<?php

namespace App\Models;

use App\Entities\AnaliseMulticriterioCriterioEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseMulticriterioCriterioEntity|array|null|object find($id = null)
 * @method AnaliseMulticriterioCriterioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseMulticriterioCriterioEntity|array|null|object first()
 */
class AnaliseMulticriterioCriterioModel extends Model
{
    protected $table            = 'analise_multicriterios_criterios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseMulticriterioCriterioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_dimensao',
        'nome',
        'descricao',
        'peso',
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
        'id_dimensao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'descricao' => [],
        'peso' => ['integer', 'max_length[3]'],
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
