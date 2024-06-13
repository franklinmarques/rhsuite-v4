<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMedicaoMensalEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMedicaoMensalEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMedicaoMensalEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMedicaoMensalEntity|array|null|object first()
 */
class EducacaoInclusivaMedicaoMensalModel extends Model
{
    protected $table            = 'ei_medicoes_mensais';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMedicaoMensalEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ano',
        'semestre',
        'mes',
        'depto',
        'id_diretoria',
        'total_escolas',
        'total_alunos',
        'total_cuidadores',
        'observacoes',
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
        'ano' => ['required', 'integer', 'max_length[4]'],
        'semestre' => ['required', 'integer', 'max_length[1]'],
        'mes' => ['required', 'integer', 'max_length[2]'],
        'depto' => ['max_length[255]'],
        'id_diretoria' => ['is_natural_no_zero', 'max_length[11]'],
        'total_escolas' => ['required', 'integer', 'max_length[11]'],
        'total_alunos' => ['required', 'integer', 'max_length[11]'],
        'total_cuidadores' => ['required', 'integer', 'max_length[11]'],
        'observacoes' => [],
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
