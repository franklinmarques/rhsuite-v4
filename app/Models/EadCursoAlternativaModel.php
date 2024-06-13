<?php

namespace App\Models;

use App\Entities\EadCursoAlternativaEntity;
use CodeIgniter\Model;

/**
 * @method EadCursoAlternativaEntity|array|null|object find($id = null)
 * @method EadCursoAlternativaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EadCursoAlternativaEntity|array|null|object first()
 */
class EadCursoAlternativaModel extends Model
{
    protected $table            = 'ead_cursos_alternativas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EadCursoAlternativaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_questao',
        'alternativa',
        'peso',
        'id_copia',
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
        'id_questao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'alternativa' => ['required'],
        'peso' => ['required', 'integer', 'max_length[3]'],
        'id_copia' => ['is_natural_no_zero', 'max_length[11]'],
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
