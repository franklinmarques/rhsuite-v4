<?php

namespace App\Models;

use App\Entities\AnalisePercepcaoGrupoEntity;
use CodeIgniter\Model;

/**
 * @method AnalisePercepcaoGrupoEntity|array|null|object find($id = null)
 * @method AnalisePercepcaoGrupoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnalisePercepcaoGrupoEntity|array|null|object first()
 */
class AnalisePercepcaoGrupoModel extends Model
{
    protected $table            = 'analise_percepcao_grupos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnalisePercepcaoGrupoEntity::class;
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
