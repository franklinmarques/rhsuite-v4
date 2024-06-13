<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaDisciplinaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaDisciplinaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaDisciplinaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaDisciplinaEntity|array|null|object first()
 */
class EducacaoInclusivaDisciplinaModel extends Model
{
    protected $table            = 'ei_disciplinas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaDisciplinaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_curso',
        'nome',
        'qtde_semestres',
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
        'id_curso' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'qtde_semestres' => ['integer', 'max_length[2]'],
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
