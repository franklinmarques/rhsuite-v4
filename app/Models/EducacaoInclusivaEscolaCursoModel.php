<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaEscolaCursoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaEscolaCursoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaEscolaCursoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaEscolaCursoEntity|array|null|object first()
 */
class EducacaoInclusivaEscolaCursoModel extends Model
{
    protected $table            = 'ei_escolas_cursos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaEscolaCursoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_escola',
        'id_curso',
        'id_diretoria_curso',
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
        'id_escola' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_curso' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_diretoria_curso' => ['is_natural_no_zero', 'max_length[11]'],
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
