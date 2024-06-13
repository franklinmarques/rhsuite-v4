<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioTelefoneUtilEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioTelefoneUtilEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioTelefoneUtilEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioTelefoneUtilEntity|array|null|object first()
 */
class IcomRecursoApoioTelefoneUtilModel extends Model
{
    protected $table            = 'icom_sp_telefones_uteis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioTelefoneUtilEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cliente',
        'id_servico',
        'descricao',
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
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_servico' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'descricao' => ['required', 'max_length[255]'],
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
