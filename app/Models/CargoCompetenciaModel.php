<?php

namespace App\Models;

use App\Entities\CargoCompetenciaEntity;
use CodeIgniter\Model;

/**
 * @method CargoCompetenciaEntity|array|null|object find($id = null)
 * @method CargoCompetenciaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CargoCompetenciaEntity|array|null|object first()
 */
class CargoCompetenciaModel extends Model
{
    protected $table            = 'cargos_competencias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CargoCompetenciaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_cargo',
        'tipo_competencia',
        'peso',
        'id_modelo',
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
        'id_cargo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo_competencia' => ['required', 'exact_length[1]'],
        'peso' => ['required', 'integer', 'max_length[11]'],
        'id_modelo' => ['is_natural_no_zero', 'max_length[11]'],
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
