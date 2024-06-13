<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioTelefoneUtilServicoEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioTelefoneUtilServicoEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioTelefoneUtilServicoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioTelefoneUtilServicoEntity|array|null|object first()
 */
class IcomRecursoApoioTelefoneUtilServicoModel extends Model
{
    protected $table            = 'icom_sp_telefones_uteis_servicos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioTelefoneUtilServicoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cliente',
        'nome',
        'telefone_1',
        'telefone_2',
        'url',
        'observacoes',
        'campo_extra',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'telefone_1' => ['max_length[255]'],
        'telefone_2' => ['max_length[255]'],
        'url' => ['max_length[255]'],
        'observacoes' => [],
        'campo_extra' => ['max_length[255]'],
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
