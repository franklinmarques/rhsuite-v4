<?php

namespace App\Models;

use App\Entities\AnalisePercepcaoEntity;
use CodeIgniter\Model;

/**
 * @method AnalisePercepcaoEntity|array|null|object find($id = null)
 * @method AnalisePercepcaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnalisePercepcaoEntity|array|null|object first()
 */
class AnalisePercepcaoModel extends Model
{
    protected $table            = 'analise_percepcao';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnalisePercepcaoEntity::class;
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
