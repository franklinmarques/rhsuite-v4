<?php

namespace App\Models;

use App\Entities\EadCursoQuestaoEntity;
use CodeIgniter\Model;

/**
 * @method EadCursoQuestaoEntity|array|null|object find($id = null)
 * @method EadCursoQuestaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EadCursoQuestaoEntity|array|null|object first()
 */
class EadCursoQuestaoModel extends Model
{
    protected $table            = 'ead_cursos_questoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EadCursoQuestaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_pagina',
        'tipo',
        'conteudo',
        'feedback_correta',
        'feedback_incorreta',
        'observacoes',
        'aleatorizacao',
        'id_biblioteca',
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
        'nome' => ['required', 'string', 'max_length[150]'],
        'id_pagina' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['exact_length[1]'],
        'conteudo' => [],
        'feedback_correta' => [],
        'feedback_incorreta' => [],
        'observacoes' => [],
        'aleatorizacao' => ['exact_length[1]'],
        'id_biblioteca' => ['is_natural_no_zero', 'max_length[11]'],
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
