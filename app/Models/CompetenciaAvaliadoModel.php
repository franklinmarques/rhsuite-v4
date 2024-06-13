<?php

namespace App\Models;

use App\Entities\CompetenciaAvaliadoEntity;
use CodeIgniter\Model;

/**
 * @method CompetenciaAvaliadoEntity|array|null|object find($id = null)
 * @method CompetenciaAvaliadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompetenciaAvaliadoEntity|array|null|object first()
 */
class CompetenciaAvaliadoModel extends Model
{
    protected $table            = 'competencias_avaliados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompetenciaAvaliadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_competencia',
        'id_usuario',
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
        'id_competencia' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
