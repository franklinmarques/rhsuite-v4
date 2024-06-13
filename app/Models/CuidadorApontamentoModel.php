<?php

namespace App\Models;

use App\Entities\CuidadorApontamentoEntity;
use CodeIgniter\Model;

/**
 * @method CuidadorApontamentoEntity|array|null|object find($id = null)
 * @method CuidadorApontamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CuidadorApontamentoEntity|array|null|object first()
 */
class CuidadorApontamentoModel extends Model
{
    protected $table            = 'cd_apontamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CuidadorApontamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocado',
        'data',
        'data_afastamento',
        'id_cuidador_sub',
        'status',
        'qtde_dias',
        'apontamento_asc',
        'apontamento_desc',
        'saldo',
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
        'data' => ['required', 'valid_date'],
        'data_afastamento' => ['valid_date'],
        'id_cuidador_sub' => ['is_natural_no_zero', 'max_length[11]'],
        'status' => ['required', 'exact_length[2]'],
        'qtde_dias' => ['integer', 'max_length[2]'],
        'apontamento_asc' => [],
        'apontamento_desc' => [],
        'saldo' => ['integer', 'max_length[11]'],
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
