<?php

namespace App\Models;

use App\Entities\IcomEventoEntity;
use CodeIgniter\Model;

/**
 * @method IcomEventoEntity|array|null|object find($id = null)
 * @method IcomEventoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomEventoEntity|array|null|object first()
 */
class IcomEventoModel extends Model
{
    protected $table            = 'icom_eventos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomEventoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocado',
        'id_old',
        'tipo_entrada',
        'entrada_automatica',
        'data_entrada',
        'hora_entrada',
        'horario_especial_entrada',
        'desconto_folha_entrada',
        'saldo_horas_entrada',
        'tipo_saida',
        'saida_automatica',
        'data_saida',
        'hora_saida',
        'horario_especial_saida',
        'desconto_folha_saida',
        'saldo_horas_saida',
        'horas_diarias',
        'minutos_folga',
        'acrescimo_folha',
        'observacoes',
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
        'id_old' => ['is_natural_no_zero', 'max_length[11]'],
        'tipo_entrada' => ['required', 'exact_length[2]'],
        'entrada_automatica' => ['integer', 'max_length[1]'],
        'data_entrada' => ['required', 'valid_date'],
        'hora_entrada' => [],
        'horario_especial_entrada' => [],
        'desconto_folha_entrada' => [],
        'saldo_horas_entrada' => [],
        'tipo_saida' => ['exact_length[2]'],
        'saida_automatica' => ['integer', 'max_length[1]'],
        'data_saida' => ['valid_date'],
        'hora_saida' => [],
        'horario_especial_saida' => [],
        'desconto_folha_saida' => [],
        'saldo_horas_saida' => [],
        'horas_diarias' => [],
        'minutos_folga' => [],
        'acrescimo_folha' => [],
        'observacoes' => [],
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
