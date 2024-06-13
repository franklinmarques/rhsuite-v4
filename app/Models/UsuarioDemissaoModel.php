<?php

namespace App\Models;

use App\Entities\UsuarioDemissaoEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioDemissaoEntity|array|null|object find($id = null)
 * @method UsuarioDemissaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioDemissaoEntity|array|null|object first()
 */
class UsuarioDemissaoModel extends Model
{
    protected $table            = 'usuarios_demissoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioDemissaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'id_empresa',
        'data_demissao',
        'motivo_demissao',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_demissao' => ['required', 'valid_date'],
        'motivo_demissao' => ['required', 'integer', 'max_length[1]'],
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
