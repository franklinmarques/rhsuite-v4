<?php

namespace App\Models;

use App\Entities\KanbanAtividadeEntity;
use CodeIgniter\Model;

/**
 * @method KanbanAtividadeEntity|array|null|object find($id = null)
 * @method KanbanAtividadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method KanbanAtividadeEntity|array|null|object first()
 */
class KanbanAtividadeModel extends Model
{
    protected $table            = 'kanban_atividades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = KanbanAtividadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_quadro',
        'id_usuario_responsavel',
        'nome',
        'descricao',
        'ordem',
        'status',
        'id_etapa_atual',
        'data_limite',
        'tempo_estimado',
        'tempo_gasto',
        'data_criacao',
        'data_fechamento',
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
        'id_quadro' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario_responsavel' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[50]'],
        'descricao' => [],
        'ordem' => ['required', 'integer', 'max_length[11]'],
        'status' => ['required', 'exact_length[1]'],
        'id_etapa_atual' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_limite' => ['valid_date'],
        'tempo_estimado' => ['integer', 'max_length[11]'],
        'tempo_gasto' => [],
        'data_criacao' => ['required', 'valid_date'],
        'data_fechamento' => ['valid_date'],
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
