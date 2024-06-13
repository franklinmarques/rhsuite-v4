<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMatriculadoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMatriculadoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMatriculadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMatriculadoEntity|array|null|object first()
 */
class EducacaoInclusivaMatriculadoModel extends Model
{
    protected $table            = 'ei_matriculados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMatriculadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao_escola',
        'id_os_aluno',
        'id_aluno',
        'aluno',
        'id_aluno_curso',
        'id_curso',
        'curso',
        'id_disciplina',
        'disciplina',
        'hipotese_diagnostica',
        'modulo',
        'status',
        'data_inicio',
        'data_termino',
        'data_recesso',
        'media_semestral',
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
        'id_alocacao_escola' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_os_aluno' => ['is_natural_no_zero', 'max_length[11]'],
        'id_aluno' => ['is_natural_no_zero', 'max_length[11]'],
        'aluno' => ['required', 'max_length[255]'],
        'id_aluno_curso' => ['is_natural_no_zero', 'max_length[11]'],
        'id_curso' => ['is_natural_no_zero', 'max_length[11]'],
        'curso' => ['max_length[255]'],
        'id_disciplina' => ['is_natural_no_zero', 'max_length[11]'],
        'disciplina' => ['max_length[255]'],
        'hipotese_diagnostica' => ['max_length[255]'],
        'modulo' => ['required', 'max_length[20]'],
        'status' => ['required', 'exact_length[1]'],
        'data_inicio' => ['valid_date'],
        'data_termino' => ['valid_date'],
        'data_recesso' => ['valid_date'],
        'media_semestral' => ['decimal', 'max_length[3]'],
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
