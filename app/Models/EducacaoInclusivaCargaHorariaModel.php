<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaCargaHorariaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaCargaHorariaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaCargaHorariaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaCargaHorariaEntity|array|null|object first()
 */
class EducacaoInclusivaCargaHorariaModel extends Model
{
    protected $table            = 'ei_cargas_horarias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaCargaHorariaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_supervisao',
        'data',
        'horario_entrada',
        'horario_saida',
        'horario_entrada_1',
        'horario_saida_1',
        'total',
        'carga_horaria',
        'saldo_dia',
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
        'id_supervisao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'horario_entrada' => [],
        'horario_saida' => [],
        'horario_entrada_1' => [],
        'horario_saida_1' => [],
        'total' => [],
        'carga_horaria' => [],
        'saldo_dia' => [],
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
