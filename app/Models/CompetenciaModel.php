<?php

namespace App\Models;

use App\Entities\CompetenciaEntity;
use CodeIgniter\Model;

/**
 * @method CompetenciaEntity|array|null|object find($id = null)
 * @method CompetenciaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompetenciaEntity|array|null|object first()
 */
class CompetenciaModel extends Model
{
    protected $table            = 'competencias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompetenciaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'id_cargo',
        'id_funcao',
        'descricao',
        'data_inicio',
        'data_termino',
        'status',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'id_cargo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
        'descricao' => ['required'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'status' => ['required', 'integer', 'max_length[1]'],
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
