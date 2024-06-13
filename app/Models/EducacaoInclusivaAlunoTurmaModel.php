<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaAlunoTurmaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaAlunoTurmaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaAlunoTurmaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaAlunoTurmaEntity|array|null|object first()
 */
class EducacaoInclusivaAlunoTurmaModel extends Model
{
    protected $table            = 'ei_alunos_turmas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaAlunoTurmaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_semestre',
        'id_disciplina',
        'id_cuidador',
        'dia_semana',
        'hora_inicio',
        'hora_termino',
        'periodo',
        'nota',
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
        'id_semestre' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_disciplina' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_cuidador' => ['is_natural_no_zero', 'max_length[11]'],
        'dia_semana' => ['integer', 'max_length[1]'],
        'hora_inicio' => [],
        'hora_termino' => [],
        'periodo' => ['exact_length[1]'],
        'nota' => ['decimal', 'max_length[3]'],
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
