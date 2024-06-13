<?php

namespace App\Models;

use App\Entities\AvaliacaoExpModeloEntity;
use CodeIgniter\Model;

/**
 * @method AvaliacaoExpModeloEntity|array|null|object find($id = null)
 * @method AvaliacaoExpModeloEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliacaoExpModeloEntity|array|null|object first()
 */
class AvaliacaoExpModeloModel extends Model
{
    protected $table            = 'avaliacao_exp_modelos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AvaliacaoExpModeloEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
        'observacao',
        'id_copia',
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
        'tipo' => ['required', 'exact_length[1]'],
        'observacao' => [],
        'id_copia' => ['is_natural_no_zero', 'max_length[11]'],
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
