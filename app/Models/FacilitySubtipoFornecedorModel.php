<?php

namespace App\Models;

use App\Entities\FacilitySubtipoFornecedorEntity;
use CodeIgniter\Model;

/**
 * @method FacilitySubtipoFornecedorEntity|array|null|object find($id = null)
 * @method FacilitySubtipoFornecedorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilitySubtipoFornecedorEntity|array|null|object first()
 */
class FacilitySubtipoFornecedorModel extends Model
{
    protected $table            = 'facilities_subtipos_fornecedores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilitySubtipoFornecedorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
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
        'nome' => ['required', 'string', 'max_length[255]'],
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
