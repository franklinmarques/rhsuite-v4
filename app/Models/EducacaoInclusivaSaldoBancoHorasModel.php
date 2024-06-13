<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaSaldoBancoHorasEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaSaldoBancoHorasEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaSaldoBancoHorasEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaSaldoBancoHorasEntity|array|null|object first()
 */
class EducacaoInclusivaSaldoBancoHorasModel extends Model
{
    protected $table            = 'ei_saldos_banco_horas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaSaldoBancoHorasEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_supervisao',
        'saldo_mes1',
        'saldo_mes2',
        'saldo_mes3',
        'saldo_mes4',
        'saldo_mes5',
        'saldo_mes6',
        'saldo_mes7',
        'saldo_acumulado_mes1',
        'saldo_acumulado_mes2',
        'saldo_acumulado_mes3',
        'saldo_acumulado_mes4',
        'saldo_acumulado_mes5',
        'saldo_acumulado_mes6',
        'saldo_acumulado_mes7',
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
        'id_supervisao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'saldo_mes1' => ['max_length[10]'],
        'saldo_mes2' => ['max_length[10]'],
        'saldo_mes3' => ['max_length[10]'],
        'saldo_mes4' => ['max_length[10]'],
        'saldo_mes5' => ['max_length[10]'],
        'saldo_mes6' => ['max_length[10]'],
        'saldo_mes7' => ['max_length[10]'],
        'saldo_acumulado_mes1' => ['max_length[10]'],
        'saldo_acumulado_mes2' => ['max_length[10]'],
        'saldo_acumulado_mes3' => ['max_length[10]'],
        'saldo_acumulado_mes4' => ['max_length[10]'],
        'saldo_acumulado_mes5' => ['max_length[10]'],
        'saldo_acumulado_mes6' => ['max_length[10]'],
        'saldo_acumulado_mes7' => ['max_length[10]'],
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
