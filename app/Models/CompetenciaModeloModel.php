<?php

namespace App\Models;

use App\Entities\CompetenciaModeloEntity;
use CodeIgniter\Model;

/**
 * @method CompetenciaModeloEntity|array|null|object find($id = null)
 * @method CompetenciaModeloEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompetenciaModeloEntity|array|null|object first()
 */
class CompetenciaModeloModel extends Model
{
    protected $table            = 'competencias_modelos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompetenciaModeloEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'tipo',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'tipo' => ['required', 'exact_length[1]'],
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
