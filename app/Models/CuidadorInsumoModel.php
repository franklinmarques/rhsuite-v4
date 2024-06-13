<?php

namespace App\Models;

use App\Entities\CuidadorInsumoEntity;
use CodeIgniter\Model;

/**
 * @method CuidadorInsumoEntity|array|null|object find($id = null)
 * @method CuidadorInsumoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CuidadorInsumoEntity|array|null|object first()
 */
class CuidadorInsumoModel extends Model
{
    protected $table            = 'cd_insumos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CuidadorInsumoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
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
        'tipo' => ['required', 'max_length[255]'],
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
