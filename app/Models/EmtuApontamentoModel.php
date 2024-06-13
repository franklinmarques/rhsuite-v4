<?php

namespace App\Models;

use App\Entities\EmtuApontamentoEntity;
use CodeIgniter\Model;

/**
 * @method EmtuApontamentoEntity|array|null|object find($id = null)
 * @method EmtuApontamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EmtuApontamentoEntity|array|null|object first()
 */
class EmtuApontamentoModel extends Model
{
    protected $table            = 'emtu_apontamento';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EmtuApontamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocado',
        'data',
        'horario_entrada',
        'horario_intervalo',
        'horario_retorno',
        'horario_saida',
        'qtde_dias',
        'hora_atraso',
        'hora_extra',
        'desconto_folha',
        'saldo_banco_horas',
        'hora_glosa',
        'observacoes',
        'status',
        'id_alocado_bck',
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
        'id_alocado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'horario_entrada' => ['valid_date'],
        'horario_intervalo' => ['valid_date'],
        'horario_retorno' => ['valid_date'],
        'horario_saida' => ['valid_date'],
        'qtde_dias' => ['integer', 'max_length[2]'],
        'hora_atraso' => [],
        'hora_extra' => [],
        'desconto_folha' => [],
        'saldo_banco_horas' => [],
        'hora_glosa' => [],
        'observacoes' => [],
        'status' => ['required', 'exact_length[2]'],
        'id_alocado_bck' => ['is_natural_no_zero', 'max_length[11]'],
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
