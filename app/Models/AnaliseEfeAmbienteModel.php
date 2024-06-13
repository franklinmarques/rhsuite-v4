<?php

namespace App\Models;

use App\Entities\AnaliseEfeAmbienteEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseEfeAmbienteEntity|array|null|object find($id = null)
 * @method AnaliseEfeAmbienteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseEfeAmbienteEntity|array|null|object first()
 */
class AnaliseEfeAmbienteModel extends Model
{
    protected $table            = 'analise_efe_ambientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseEfeAmbienteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'status',
        'risco_oportunidade',
        'peso',
        'impacto',
        'probabilidade_ocorrencia',
        'resultado',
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
        'status' => ['required', 'integer', 'max_length[1]'],
        'risco_oportunidade' => ['required'],
        'peso' => ['integer', 'max_length[3]'],
        'impacto' => ['integer', 'max_length[1]'],
        'probabilidade_ocorrencia' => ['integer', 'max_length[3]'],
        'resultado' => ['decimal', 'max_length[5]'],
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
