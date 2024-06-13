<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMatriculadoTurmaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMatriculadoTurmaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMatriculadoTurmaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMatriculadoTurmaEntity|array|null|object first()
 */
class EducacaoInclusivaMatriculadoTurmaModel extends Model
{
    protected $table            = 'ei_matriculados_turmas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMatriculadoTurmaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_matriculado',
        'id_alocado_horario',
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
        'id_matriculado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_alocado_horario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
