<?php

namespace App\Models;

use App\Entities\AnaliseIfeAmbienteEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseIfeAmbienteEntity|array|null|object find($id = null)
 * @method AnaliseIfeAmbienteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseIfeAmbienteEntity|array|null|object first()
 */
class AnaliseIfeAmbienteModel extends Model
{
    protected $table            = 'analise_ife_ambientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseIfeAmbienteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'status',
        'ponto_fraco_forte',
        'peso',
        'impacto',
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
        'ponto_fraco_forte' => ['required'],
        'peso' => ['permit_empty', 'integer', 'greater_than_equal_to[0]', 'less_than_equal_to[100]'],
        'impacto' => ['permit_empty', 'integer', 'greater_than_equal_to[0]', 'less_than_equal_to[5]'],
        'resultado' => ['permit_empty', 'integer', 'greater_than_equal_to[0]', 'less_than_equal_to[500]'],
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
