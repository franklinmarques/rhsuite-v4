<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioSiteBuscaEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioSiteBuscaEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioSiteBuscaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioSiteBuscaEntity|array|null|object first()
 */
class IcomRecursoApoioSiteBuscaModel extends Model
{
    protected $table            = 'icom_sp_sites_busca';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioSiteBuscaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'link_acesso',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'link_acesso' => ['required', 'max_length[255]'],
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
