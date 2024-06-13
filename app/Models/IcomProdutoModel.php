<?php

namespace App\Models;

use App\Entities\IcomProdutoEntity;
use CodeIgniter\Model;

/**
 * @method IcomProdutoEntity|array|null|object find($id = null)
 * @method IcomProdutoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomProdutoEntity|array|null|object first()
 */
class IcomProdutoModel extends Model
{
    protected $table            = 'icom_produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomProdutoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_setor',
        'codigo',
        'nome',
        'tipo',
        'dupla',
        'preco',
        'custo',
        'tipo_cobranca',
        'centro_custo',
        'complementos',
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
        'id_setor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'codigo' => ['required', 'max_length[20]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'tipo' => ['required', 'exact_length[1]'],
        'dupla' => ['integer', 'max_length[1]'],
        'preco' => ['required', 'decimal', 'max_length[10]'],
        'custo' => ['decimal', 'max_length[10]'],
        'tipo_cobranca' => ['required', 'exact_length[1]'],
        'centro_custo' => ['max_length[255]'],
        'complementos' => [],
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
