<?php

namespace App\Models;

use App\Entities\AnaliseMulticriterioEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseMulticriterioEntity|array|null|object find($id = null)
 * @method AnaliseMulticriterioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseMulticriterioEntity|array|null|object first()
 */
class AnaliseMulticriterioModel extends Model
{
    protected $table            = 'analise_multicriterios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseMulticriterioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'data',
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
        'descricao' => [],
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
