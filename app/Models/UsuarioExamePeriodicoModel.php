<?php

namespace App\Models;

use App\Entities\UsuarioExamePeriodicoEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioExamePeriodicoEntity|array|null|object find($id = null)
 * @method UsuarioExamePeriodicoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioExamePeriodicoEntity|array|null|object first()
 */
class UsuarioExamePeriodicoModel extends Model
{
    protected $table            = 'usuarios_exames_periodicos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioExamePeriodicoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'data_programada',
        'data_realizacao',
        'data_entrega',
        'data_entrega_copia',
        'local_exame',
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
        'data_programada' => ['required', 'valid_date'],
        'data_realizacao' => ['valid_date'],
        'data_entrega' => ['valid_date'],
        'data_entrega_copia' => ['valid_date'],
        'local_exame' => ['max_length[255]'],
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
