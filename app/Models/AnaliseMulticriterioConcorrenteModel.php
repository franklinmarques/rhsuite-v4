<?php

namespace App\Models;

use App\Entities\AnaliseMulticriterioConcorrenteEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseMulticriterioConcorrenteEntity|array|null|object find($id = null)
 * @method AnaliseMulticriterioConcorrenteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseMulticriterioConcorrenteEntity|array|null|object first()
 */
class AnaliseMulticriterioConcorrenteModel extends Model
{
    protected $table            = 'analise_multicriterios_concorrentes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseMulticriterioConcorrenteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'nome',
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
