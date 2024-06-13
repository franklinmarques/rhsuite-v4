<?php

namespace App\Models;

use App\Entities\CompraFornecedorPrestadorEntity;
use CodeIgniter\Model;

/**
 * @method CompraFornecedorPrestadorEntity|array|null|object find($id = null)
 * @method CompraFornecedorPrestadorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CompraFornecedorPrestadorEntity|array|null|object first()
 */
class CompraFornecedorPrestadorModel extends Model
{
    protected $table            = 'compras_fornecedores_prestadores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CompraFornecedorPrestadorEntity::class;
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
