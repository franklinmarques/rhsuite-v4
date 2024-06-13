<?php

namespace App\Models;

use App\Entities\RecrutamentoPerguntaEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoPerguntaEntity|array|null|object find($id = null)
 * @method RecrutamentoPerguntaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoPerguntaEntity|array|null|object first()
 */
class RecrutamentoPerguntaModel extends Model
{
    protected $table            = 'recrutamento_perguntas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoPerguntaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_modelo',
        'pergunta',
        'tipo_resposta',
        'tipo_eneagrama',
        'id_competencia',
        'competencia',
        'justificativa',
        'valor_min',
        'valor_max',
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
        'tipo_resposta' => ['required', 'exact_length[1]'],
        'tipo_eneagrama' => ['integer', 'max_length[1]'],
        'id_competencia' => ['is_natural_no_zero', 'max_length[11]'],
        'competencia' => ['max_length[255]'],
        'justificativa' => ['integer', 'max_length[1]'],
        'valor_min' => ['integer', 'max_length[11]'],
        'valor_max' => ['integer', 'max_length[11]'],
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
