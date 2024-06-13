<?php

namespace App\Models;

use App\Entities\DimensionamentoExecutorEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoExecutorEntity|array|null|object find($id = null)
 * @method DimensionamentoExecutorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoExecutorEntity|array|null|object first()
 */
class DimensionamentoExecutorModel extends Model
{
    protected $table            = 'dimensionamento_executores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoExecutorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_crono_analise',
        'tipo',
        'id_equipe',
        'id_usuario',
        'status_apontamento_ativo',
        'tipo_apuracao',
        'nivel_apuracao',
        'id_processo_apuracao',
        'id_atividade_apuracao',
        'id_etapa_apuracao',
        'data_inicio_apuracao',
        'data_termino_apuracao',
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
        'id_crono_analise' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['required', 'exact_length[1]'],
        'id_equipe' => ['is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'status_apontamento_ativo' => ['integer', 'max_length[1]'],
        'tipo_apuracao' => ['exact_length[1]'],
        'nivel_apuracao' => ['integer', 'max_length[1]'],
        'id_processo_apuracao' => ['is_natural_no_zero', 'max_length[11]'],
        'id_atividade_apuracao' => ['is_natural_no_zero', 'max_length[11]'],
        'id_etapa_apuracao' => ['is_natural_no_zero', 'max_length[11]'],
        'data_inicio_apuracao' => ['valid_date'],
        'data_termino_apuracao' => ['valid_date'],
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
