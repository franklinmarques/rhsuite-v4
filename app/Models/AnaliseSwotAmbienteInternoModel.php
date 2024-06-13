<?php

namespace App\Models;

use App\Entities\AnaliseSwotAmbienteInternoEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseSwotAmbienteInternoEntity|array|null|object find($id = null)
 * @method AnaliseSwotAmbienteInternoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseSwotAmbienteInternoEntity|array|null|object first()
 */
class AnaliseSwotAmbienteInternoModel extends Model
{
    protected $table            = 'analise_swot_ambiente_interno';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseSwotAmbienteInternoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'status',
        'ponto_fraco_forte',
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
