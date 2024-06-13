<?php

namespace App\Models;

use App\Entities\AssessmentModeloEntity;
use CodeIgniter\Model;

/**
 * @method AssessmentModeloEntity|array|null|object find($id = null)
 * @method AssessmentModeloEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AssessmentModeloEntity|array|null|object first()
 */
class AssessmentModeloModel extends Model
{
    protected $table            = 'assessments_modelos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AssessmentModeloEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_empresa',
        'tipo',
        'tipo_old',
        'observacoes',
        'instrucoes',
        'aleatorizacao',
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
        'nome' => ['required', 'string', 'max_length[50]'],
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['required', 'exact_length[1]'],
        'tipo_old' => ['required', 'exact_length[1]'],
        'observacoes' => [],
        'instrucoes' => [],
        'aleatorizacao' => ['exact_length[1]'],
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
