<?php

namespace App\Models;

use App\Entities\AnaliseAdlMaturidadeEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseAdlMaturidadeEntity|array|null|object find($id = null)
 * @method AnaliseAdlMaturidadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseAdlMaturidadeEntity|array|null|object first()
 */
class AnaliseAdlMaturidadeModel extends Model
{
    protected $table            = 'analise_adl_maturidades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseAdlMaturidadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_produto',
        'grau_maturidade',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = '';

    // Validation
    protected $validationRules      = [
        'id_produto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'grau_maturidade' => ['required', 'integer', 'max_length[1]'],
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
