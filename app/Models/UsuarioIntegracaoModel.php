<?php

namespace App\Models;

use App\Entities\UsuarioIntegracaoEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioIntegracaoEntity|array|null|object find($id = null)
 * @method UsuarioIntegracaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioIntegracaoEntity|array|null|object first()
 */
class UsuarioIntegracaoModel extends Model
{
    protected $table            = 'usuarios_integracoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioIntegracaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'data_inicio',
        'data_termino',
        'atividades_desenvolvidas',
        'realizadores',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_inicio' => ['required', 'valid_date'],
        'data_termino' => ['required', 'valid_date'],
        'atividades_desenvolvidas' => ['required'],
        'realizadores' => ['required', 'max_length[255]'],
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
