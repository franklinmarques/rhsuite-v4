<?php

namespace App\Models;

use App\Entities\AvaliacaoExpDesempenhoEntity;
use CodeIgniter\Model;

/**
 * @method AvaliacaoExpDesempenhoEntity|array|null|object find($id = null)
 * @method AvaliacaoExpDesempenhoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliacaoExpDesempenhoEntity|array|null|object first()
 */
class AvaliacaoExpDesempenhoModel extends Model
{
    protected $table            = 'avaliacao_exp_desempenhos';
    protected $primaryKey       = 'id_avaliador';
    protected $useAutoIncrement = false;
    protected $returnType       = AvaliacaoExpDesempenhoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_avaliador',
        'pontos_fortes',
        'pontos_fracos',
        'observacoes',
        'data',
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
        'id_avaliador' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'pontos_fortes' => ['max_length[4294967295]'],
        'pontos_fracos' => ['max_length[4294967295]'],
        'observacoes' => ['max_length[4294967295]'],
        'data' => ['valid_date'],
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
