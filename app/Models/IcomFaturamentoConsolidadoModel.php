<?php

namespace App\Models;

use App\Entities\IcomFaturamentoConsolidadoEntity;
use CodeIgniter\Model;

/**
 * @method IcomFaturamentoConsolidadoEntity|array|null|object find($id = null)
 * @method IcomFaturamentoConsolidadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomFaturamentoConsolidadoEntity|array|null|object first()
 */
class IcomFaturamentoConsolidadoModel extends Model
{
    protected $table            = 'icom_faturamentos_consolidados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomFaturamentoConsolidadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_aprovacao',
        'id_cliente',
        'total_horas',
        'valor_total',
        'data_validacao',
        'data_nova_validacao',
        'data_aprovacao',
        'data_faturado',
        'assinatura_validador',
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
        'id_aprovacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'total_horas' => ['decimal', 'max_length[10]'],
        'valor_total' => ['decimal', 'max_length[10]'],
        'data_validacao' => ['valid_date'],
        'data_nova_validacao' => ['valid_date'],
        'data_aprovacao' => ['valid_date'],
        'data_faturado' => ['valid_date'],
        'assinatura_validador' => ['max_length[255]'],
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
