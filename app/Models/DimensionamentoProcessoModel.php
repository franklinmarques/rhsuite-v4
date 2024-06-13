<?php

namespace App\Models;

use App\Entities\DimensionamentoProcessoEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoProcessoEntity|array|null|object find($id = null)
 * @method DimensionamentoProcessoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoProcessoEntity|array|null|object first()
 */
class DimensionamentoProcessoModel extends Model
{
    protected $table            = 'dimensionamento_processos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoProcessoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_depto',
        'id_area',
        'id_setor',
        'nome',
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
        'id_depto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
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
