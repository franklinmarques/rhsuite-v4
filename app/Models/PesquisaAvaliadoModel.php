<?php

namespace App\Models;

use App\Entities\PesquisaAvaliadoEntity;
use CodeIgniter\Model;

/**
 * @method PesquisaAvaliadoEntity|array|null|object find($id = null)
 * @method PesquisaAvaliadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PesquisaAvaliadoEntity|array|null|object first()
 */
class PesquisaAvaliadoModel extends Model
{
    protected $table            = 'pesquisa_avaliados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PesquisaAvaliadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_pesquisa',
        'id_avaliado',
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
        'id_pesquisa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_avaliado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
