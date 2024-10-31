<?php

namespace App\Models;

use App\Entities\AnaliseAdlEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseAdlEntity|array|null|object find($id = null)
 * @method AnaliseAdlEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseAdlEntity|array|null|object first()
 */
class AnaliseAdlModel extends Model
{
    protected $table            = 'analise_adl';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseAdlEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'data',
        'tipo',
        'descricao',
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
        'data' => ['required', 'valid_date'],
        'tipo' => ['required', 'exact_length[1]'],
        'descricao' => ['permit_empty', 'string'],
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
