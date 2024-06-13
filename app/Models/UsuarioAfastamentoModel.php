<?php

namespace App\Models;

use App\Entities\UsuarioAfastamentoEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioAfastamentoEntity|array|null|object find($id = null)
 * @method UsuarioAfastamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioAfastamentoEntity|array|null|object first()
 */
class UsuarioAfastamentoModel extends Model
{
    protected $table            = 'usuarios_afastamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioAfastamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'id_empresa',
        'data_afastamento',
        'motivo_afastamento',
        'motivo_afastamento_bck',
        'data_pericia_medica',
        'data_limite_beneficio',
        'data_retorno',
        'historico_afastamento',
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
        'data_afastamento' => ['required', 'valid_date'],
        'motivo_afastamento' => ['integer', 'max_length[1]'],
        'motivo_afastamento_bck' => ['max_length[255]'],
        'data_pericia_medica' => ['valid_date'],
        'data_limite_beneficio' => ['valid_date'],
        'data_retorno' => ['valid_date'],
        'historico_afastamento' => [],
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
