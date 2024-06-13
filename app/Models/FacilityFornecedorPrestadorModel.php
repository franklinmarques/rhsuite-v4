<?php

namespace App\Models;

use App\Entities\FacilityFornecedorPrestadorEntity;
use CodeIgniter\Model;

/**
 * @method FacilityFornecedorPrestadorEntity|array|null|object find($id = null)
 * @method FacilityFornecedorPrestadorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityFornecedorPrestadorEntity|array|null|object first()
 */
class FacilityFornecedorPrestadorModel extends Model
{
    protected $table            = 'facilities_fornecedores_prestadores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityFornecedorPrestadorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
        'id_subtipo',
        'vinculo',
        'vinculo_old',
        'pessoa_contato',
        'telefone',
        'email',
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
        'tipo' => ['required', 'integer', 'max_length[1]'],
        'id_subtipo' => ['required', 'is_natural_no_zero', 'max_length[1]'],
        'vinculo' => ['integer', 'max_length[1]'],
        'vinculo_old' => ['max_length[255]'],
        'pessoa_contato' => ['max_length[255]'],
        'telefone' => ['max_length[255]'],
        'email' => ['max_length[255]'],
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
