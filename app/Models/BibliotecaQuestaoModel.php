<?php

namespace App\Models;

use App\Entities\BibliotecaQuestaoEntity;
use CodeIgniter\Model;

/**
 * @method BibliotecaQuestaoEntity|array|null|object find($id = null)
 * @method BibliotecaQuestaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method BibliotecaQuestaoEntity|array|null|object first()
 */
/**
 * @method BibliotecaQuestaoEntity|array|null|object find($id = null)
 * @method BibliotecaQuestaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method BibliotecaQuestaoEntity|array|null|object first()
 */
class BibliotecaQuestaoModel extends Model
{
    protected $table            = 'biblioteca_questoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = BibliotecaQuestaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
        'conteudo',
        'feedback_correta',
        'feedback_incorreta',
        'observacoes',
        'aleatorizacao',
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
        'id_empresa' => ['is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[150]'],
        'tipo' => ['required', 'exact_length[1]'],
        'conteudo' => ['required'],
        'feedback_correta' => [],
        'feedback_incorreta' => [],
        'observacoes' => [],
        'aleatorizacao' => ['exact_length[1]'],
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
