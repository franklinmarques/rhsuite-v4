<?php

namespace App\Models;

use App\Entities\UsuarioApontamentoHorasEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioApontamentoHorasEntity|array|null|object find($id = null)
 * @method UsuarioApontamentoHorasEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioApontamentoHorasEntity|array|null|object first()
 */
class UsuarioApontamentoHorasModel extends Model
{
    protected $table            = 'usuarios_apontamentos_horas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioApontamentoHorasEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'data_hora',
        'turno_evento',
        'latitude',
        'longitude',
        'saldo_horas',
        'banco_horas',
        'descontos_folha',
        'modo_cadastramento',
        'id_depto',
        'id_area',
        'id_setor',
        'justificativa',
        'aceite_justificativa',
        'data_aceite',
        'observacoes_aceite',
        'id_usuario_aceite',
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
        'data_hora' => ['required', 'valid_date'],
        'turno_evento' => ['required', 'exact_length[1]'],
        'latitude' => ['decimal', 'max_length[7]'],
        'longitude' => ['decimal', 'max_length[7]'],
        'saldo_horas' => [],
        'banco_horas' => [],
        'descontos_folha' => [],
        'modo_cadastramento' => ['exact_length[1]'],
        'id_depto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'justificativa' => [],
        'aceite_justificativa' => ['exact_length[1]'],
        'data_aceite' => ['valid_date'],
        'observacoes_aceite' => [],
        'id_usuario_aceite' => ['is_natural_no_zero', 'max_length[11]'],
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
