<?php

namespace App\Models;

use App\Entities\AvaliacaoExpAvaliadorEntity;
use CodeIgniter\Model;

/**
 * @method AvaliacaoExpAvaliadorEntity|array|null|object find($id = null)
 * @method AvaliacaoExpAvaliadorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliacaoExpAvaliadorEntity|array|null|object first()
 */
class AvaliacaoExpAvaliadorModel extends Model
{
    protected $table            = 'avaliacao_exp_avaliadores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AvaliacaoExpAvaliadorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_avaliado',
        'id_avaliador',
        'data_avaliacao',
        'id_evento',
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
        'id_avaliado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_avaliador' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_avaliacao' => ['required', 'valid_date'],
        'id_evento' => ['is_natural_no_zero', 'max_length[11]'],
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
