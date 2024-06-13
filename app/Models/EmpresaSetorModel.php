<?php

namespace App\Models;

use App\Entities\EmpresaSetorEntity;
use CodeIgniter\Model;

/**
 * @method EmpresaSetorEntity|array|null|object find($id = null)
 * @method EmpresaSetorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EmpresaSetorEntity|array|null|object first()
 */
class EmpresaSetorModel extends Model
{
    protected $table            = 'empresa_setores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EmpresaSetorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_area',
        'nome',
        'cnpj',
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
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'cnpj' => ['max_length[18]'],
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
