<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioTelefoneUtilClienteEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioTelefoneUtilClienteEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioTelefoneUtilClienteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioTelefoneUtilClienteEntity|array|null|object first()
 */
class IcomRecursoApoioTelefoneUtilClienteModel extends Model
{
    protected $table            = 'icom_sp_telefones_uteis_clientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioTelefoneUtilClienteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_categoria',
        'nome',
        'id_estado',
        'id_cidade',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_categoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'id_estado' => ['is_natural_no_zero', 'max_length[11]'],
        'id_cidade' => ['is_natural_no_zero', 'max_length[11]'],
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
