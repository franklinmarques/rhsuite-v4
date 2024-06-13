<?php

namespace App\Models;

use App\Entities\AvaliacaoExpPerguntaEntity;
use CodeIgniter\Model;

/**
 * @method AvaliacaoExpPerguntaEntity|array|null|object find($id = null)
 * @method AvaliacaoExpPerguntaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AvaliacaoExpPerguntaEntity|array|null|object first()
 */
class AvaliacaoExpPerguntaModel extends Model
{
    protected $table            = 'avaliacao_exp_perguntas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AvaliacaoExpPerguntaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_modelo',
        'pergunta',
        'tipo',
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
        'pergunta' => ['required'],
        'tipo' => ['required', 'exact_length[1]'],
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
