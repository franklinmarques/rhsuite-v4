<?php

namespace App\Models;

use App\Entities\AtividadeEntity;
use CodeIgniter\Model;

/**
 * @method AtividadeEntity|array|null|object find($id = null)
 * @method AtividadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AtividadeEntity|array|null|object first()
 */
class AtividadeModel extends Model
{
    protected $table            = 'atividades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AtividadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_atividade_mae',
        'id_usuario',
        'tipo',
        'prioridade',
        'cliente_solicitante',
        'atividade',
        'data_cadastro',
        'data_limite',
        'data_lembrete',
        'data_fechamento',
        'status',
        'observacoes',
        'proximos_passos',
        'pendencias',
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
        'id_atividade_mae' => ['is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['required', 'exact_length[1]'],
        'prioridade' => ['required', 'integer', 'max_length[1]'],
        'cliente_solicitante' => ['max_length[255]'],
        'atividade' => ['required'],
        'data_cadastro' => ['required', 'valid_date'],
        'data_limite' => ['required', 'valid_date'],
        'data_lembrete' => ['required', 'valid_date'],
        'data_fechamento' => ['valid_date'],
        'status' => ['required', 'integer', 'max_length[1]'],
        'observacoes' => [],
        'proximos_passos' => [],
        'pendencias' => [],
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
