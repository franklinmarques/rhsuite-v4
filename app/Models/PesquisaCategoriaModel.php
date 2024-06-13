<?php

namespace App\Models;

use App\Entities\PesquisaCategoriaEntity;
use CodeIgniter\Model;

/**
 * @method PesquisaCategoriaEntity|array|null|object find($id = null)
 * @method PesquisaCategoriaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PesquisaCategoriaEntity|array|null|object first()
 */
class PesquisaCategoriaModel extends Model
{
    protected $table            = 'pesquisa_categorias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PesquisaCategoriaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_modelo',
        'categoria',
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
        'id_modelo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'categoria' => ['required', 'max_length[50]'],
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
