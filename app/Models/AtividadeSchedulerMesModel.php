<?php

namespace App\Models;

use App\Entities\AtividadeSchedulerMesEntity;
use CodeIgniter\Model;

/**
 * @method AtividadeSchedulerMesEntity|array|null|object find($id = null)
 * @method AtividadeSchedulerMesEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AtividadeSchedulerMesEntity|array|null|object first()
 */
class AtividadeSchedulerMesModel extends Model
{
    protected $table            = 'atividades_scheduler_meses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AtividadeSchedulerMesEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_atividade_scheduler',
        'janeiro',
        'fevereiro',
        'marco',
        'abril',
        'maio',
        'junho',
        'julho',
        'agosto',
        'setembro',
        'outubro',
        'novembro',
        'dezembro',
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
        'id_atividade_scheduler' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'janeiro' => ['integer', 'max_length[1]'],
        'fevereiro' => ['integer', 'max_length[1]'],
        'marco' => ['integer', 'max_length[1]'],
        'abril' => ['integer', 'max_length[1]'],
        'maio' => ['integer', 'max_length[1]'],
        'junho' => ['integer', 'max_length[1]'],
        'julho' => ['integer', 'max_length[1]'],
        'agosto' => ['integer', 'max_length[1]'],
        'setembro' => ['integer', 'max_length[1]'],
        'outubro' => ['integer', 'max_length[1]'],
        'novembro' => ['integer', 'max_length[1]'],
        'dezembro' => ['integer', 'max_length[1]'],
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
