<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaOrdemServicoTurmaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaOrdemServicoTurmaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaOrdemServicoTurmaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaOrdemServicoTurmaEntity|array|null|object first()
 */
class EducacaoInclusivaOrdemServicoTurmaModel extends Model
{
    protected $table            = 'ei_ordens_servico_turmas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaOrdemServicoTurmaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_os_aluno',
        'id_os_horario',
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
        'id_os_aluno' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_os_horario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
