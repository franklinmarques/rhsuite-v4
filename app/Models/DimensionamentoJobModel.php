<?php

namespace App\Models;

use App\Entities\DimensionamentoJobEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoJobEntity|array|null|object find($id = null)
 * @method DimensionamentoJobEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoJobEntity|array|null|object first()
 */
class DimensionamentoJobModel extends Model
{
    protected $table            = 'dimensionamento_jobs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoJobEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_plano_trabalho',
        'nome',
        'data_inicio',
        'data_termino',
        'horario_inicio',
        'horario_termino',
        'plano_diario',
        'status',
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
        'id_plano_trabalho' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'horario_inicio' => [],
        'horario_termino' => [],
        'plano_diario' => ['required', 'integer', 'max_length[1]'],
        'status' => ['required', 'exact_length[1]'],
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
