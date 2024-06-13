<?php

namespace App\Models;

use App\Entities\DimensionamentoPlanoTrabalhoEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoPlanoTrabalhoEntity|array|null|object find($id = null)
 * @method DimensionamentoPlanoTrabalhoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoPlanoTrabalhoEntity|array|null|object first()
 */
class DimensionamentoPlanoTrabalhoModel extends Model
{
    protected $table            = 'dimensionamento_planos_trabalho';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoPlanoTrabalhoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'data_inicio',
        'data_termino',
        'plano_diario',
        'status',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'plano_diario' => ['required', 'integer', 'max_length[1]'],
        'status' => ['required', 'exact_length[1]'],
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
