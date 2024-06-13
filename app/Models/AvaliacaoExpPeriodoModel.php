<?php

namespace App\Models;

use App\Entities\AvaliacaoExpPeriodoEntity;
use CodeIgniter\Model;

/**
 * @method AvaliacaoExpPeriodoEntity|array|null|object find($id = null)
 * @method AvaliacaoExpPeriodoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliacaoExpPeriodoEntity|array|null|object first()
 */
class AvaliacaoExpPeriodoModel extends Model
{
    protected $table            = 'avaliacao_exp_periodos';
    protected $primaryKey       = 'id_avaliado';
    protected $useAutoIncrement = false;
    protected $returnType       = AvaliacaoExpPeriodoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_avaliado',
        'pontos_fortes',
        'pontos_fracos',
        'feedback1',
        'data_feedback1',
        'feedback2',
        'data_feedback2',
        'feedback3',
        'data_feedback3',
        'parecer_final',
        'data',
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
        'id_avaliado' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'pontos_fortes' => ['max_length[4294967295]'],
        'pontos_fracos' => ['max_length[4294967295]'],
        'feedback1' => ['max_length[4294967295]'],
        'data_feedback1' => ['valid_date'],
        'feedback2' => ['max_length[4294967295]'],
        'data_feedback2' => ['valid_date'],
        'feedback3' => ['max_length[4294967295]'],
        'data_feedback3' => ['valid_date'],
        'parecer_final' => ['exact_length[1]'],
        'data' => ['valid_date'],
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
