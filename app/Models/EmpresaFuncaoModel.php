<?php

namespace App\Models;

use App\Entities\EmpresaFuncaoEntity;
use CodeIgniter\Model;

/**
 * @method EmpresaFuncaoEntity|array|null|object find($id = null)
 * @method EmpresaFuncaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EmpresaFuncaoEntity|array|null|object first()
 */
class EmpresaFuncaoModel extends Model
{
    protected $table            = 'empresa_funcoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EmpresaFuncaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cargo',
        'nome',
        'ocupacao_cbo',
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
        'id_cargo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'ocupacao_cbo' => ['permit_empty', 'integer', 'max_length[2]'],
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
