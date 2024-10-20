<?php

namespace App\Models;

use App\Entities\FacilityOrdemServicoEntity;
use CodeIgniter\Model;

/**
 * @method FacilityOrdemServicoEntity|array|null|object find($id = null)
 * @method FacilityOrdemServicoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityOrdemServicoEntity|array|null|object first()
 */
class FacilityOrdemServicoModel extends Model
{
    use UploadTrait;

    protected $table            = 'facilities_ordens_servico';
    protected $primaryKey       = 'numero_os';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityOrdemServicoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'numero_os',
        'id_usuario',
        'data_abertura',
        'data_resolucao_problema',
        'data_tratamento',
        'data_fechamento',
        'status',
        'prioridade',
        'id_requisitante',
        'id_depto',
        'id_area',
        'id_setor',
        'descricao_problema',
        'descricao_solicitacao',
        'complemento',
        'observacoes',
        'arquivo',
        'resolucao_satisfatoria',
        'observacoes_positivas',
        'observacoes_negativas',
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
        'numero_os' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'data_abertura' => ['required', 'valid_date'],
        'data_resolucao_problema' => ['valid_date'],
        'data_tratamento' => ['valid_date'],
        'data_fechamento' => ['valid_date'],
        'status' => ['required', 'exact_length[1]'],
        'prioridade' => ['required', 'integer', 'max_length[1]'],
        'id_requisitante' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_depto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'descricao_problema' => ['max_length[4294967295]'],
        'descricao_solicitacao' => ['max_length[4294967295]'],
        'complemento' => ['max_length[65535]'],
        'observacoes' => ['max_length[4294967295]'],
        'arquivo' => ['max_length[255]'],
        'resolucao_satisfatoria' => ['exact_length[1]'],
        'observacoes_positivas' => ['max_length[4294967295]'],
        'observacoes_negativas' => ['max_length[4294967295]'],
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
