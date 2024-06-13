<?php

namespace App\Models;

use App\Entities\UsuarioContratoEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioContratoEntity|array|null|object find($id = null)
 * @method UsuarioContratoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioContratoEntity|array|null|object first()
 */
class UsuarioContratoModel extends Model
{
    protected $table            = 'usuarios_contratos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioContratoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'data_assinatura',
        'id_depto',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'contrato',
        'valor_posto',
        'conversor_dia',
        'conversor_hora',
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
        'data_assinatura' => ['required', 'valid_date'],
        'id_depto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_cargo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'contrato' => ['max_length[255]'],
        'valor_posto' => ['required', 'decimal', 'max_length[10]'],
        'conversor_dia' => ['decimal', 'max_length[10]'],
        'conversor_hora' => ['decimal', 'max_length[10]'],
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
