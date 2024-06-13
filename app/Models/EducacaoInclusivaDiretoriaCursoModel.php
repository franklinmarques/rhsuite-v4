<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaDiretoriaCursoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaDiretoriaCursoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaDiretoriaCursoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaDiretoriaCursoEntity|array|null|object first()
 */
class EducacaoInclusivaDiretoriaCursoModel extends Model
{
    protected $table            = 'ei_diretoria_cursos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaDiretoriaCursoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_diretoria',
        'id_curso',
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
        'id_diretoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_curso' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
