<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioLigacaoSacEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioLigacaoSacEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioLigacaoSacEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioLigacaoSacEntity|array|null|object first()
 */
class IcomRecursoApoioLigacaoSacModel extends Model
{
    protected $table            = 'icom_sp_ligacoes_sac';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioLigacaoSacEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'data',
        'nome_empresa',
        'protocolo',
        'telefone',
        'atendimento',
        'tipo_servico',
        'privado',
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
        'data' => ['required', 'valid_date'],
        'nome_empresa' => ['required', 'string', 'max_length[255]'],
        'protocolo' => ['required', 'max_length[25]'],
        'telefone' => ['max_length[255]'],
        'atendimento' => ['required', 'exact_length[1]'],
        'tipo_servico' => ['required', 'max_length[255]'],
        'privado' => ['required', 'integer', 'max_length[1]'],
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
