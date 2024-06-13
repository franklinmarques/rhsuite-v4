<?php

namespace App\Models;

use App\Entities\AnalisePercepcaoGrupoConcorrenteEntity;
use CodeIgniter\Model;

/**
 * @method AnalisePercepcaoGrupoConcorrenteEntity|array|null|object find($id = null)
 * @method AnalisePercepcaoGrupoConcorrenteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnalisePercepcaoGrupoConcorrenteEntity|array|null|object first()
 */
class AnalisePercepcaoGrupoConcorrenteModel extends Model
{
    protected $table            = 'analise_percepcao_grupos_concorrentes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnalisePercepcaoGrupoConcorrenteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_grupo',
        'id_concorrente',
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
        'id_grupo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_concorrente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
