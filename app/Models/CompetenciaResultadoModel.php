<?php

namespace App\Models;

use App\Entities\CompetenciaResultadoEntity;
use CodeIgniter\Model;

/**
 * @method CompetenciaResultadoEntity|array|null|object find($id = null)
 * @method CompetenciaResultadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompetenciaResultadoEntity|array|null|object first()
 */
class CompetenciaResultadoModel extends Model
{
    protected $table            = 'competencias_resultados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompetenciaResultadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_avaliador',
        'cargo_dimensao',
        'nivel',
        'atitude',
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
        'id_avaliador' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'cargo_dimensao' => ['required', 'integer', 'max_length[11]'],
        'nivel' => ['integer', 'max_length[11]'],
        'atitude' => ['integer', 'max_length[11]'],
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
