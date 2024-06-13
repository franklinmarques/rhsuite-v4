<?php

namespace App\Models;

use App\Entities\MunicipioEntity;
use CodeIgniter\Model;

/**
 * @method MunicipioEntity|array|null|object find($id = null)
 * @method MunicipioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method MunicipioEntity|array|null|object first()
 */
class MunicipioModel extends Model
{
    protected $table            = 'municipios';
    protected $primaryKey       = 'cod_mun';
    protected $useAutoIncrement = false;
    protected $returnType       = MunicipioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'cod_mun',
        'cod_uf',
        'municipio',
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
        'cod_mun' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'cod_uf' => ['required', 'integer', 'max_length[11]'],
        'municipio' => ['required', 'max_length[40]'],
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
