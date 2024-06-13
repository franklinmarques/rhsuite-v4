<?php

namespace App\Models;

use App\Entities\IcomClienteProdutoEntity;
use CodeIgniter\Model;

/**
 * @method IcomClienteProdutoEntity|array|null|object find($id = null)
 * @method IcomClienteProdutoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomClienteProdutoEntity|array|null|object first()
 */
class IcomClienteProdutoModel extends Model
{
    protected $table            = 'icom_clientes_produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomClienteProdutoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cliente',
        'id_produto',
        'valor_faturamento',
        'valor_pagamento',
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
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_produto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'valor_faturamento' => ['required', 'decimal', 'max_length[10]'],
        'valor_pagamento' => ['required', 'decimal', 'max_length[10]'],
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
