<?php

namespace App\Models;

use App\Entities\EstadoEntity;
use CodeIgniter\Model;

/**
 * @method EstadoEntity|array|null|object find($id = null)
 * @method EstadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EstadoEntity|array|null|object first()
 */
class EstadoModel extends Model
{
    protected $table            = 'estados';
    protected $primaryKey       = 'cod_uf';
    protected $useAutoIncrement = false;
    protected $returnType       = EstadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'cod_uf',
        'estado',
        'uf',
        'cod_capital',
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
        'cod_uf' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[2]'],
        'estado' => ['required', 'alpha_space', 'max_length[30]'],
        'uf' => ['required', 'alpha', 'exact_length[2]'],
        'cod_capital' => ['integer', 'max_length[11]'],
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
