<?php

namespace App\Models;

use App\Entities\UsuarioApontamentoHoras2Entity;
use CodeIgniter\Model;

/**
 * @method UsuarioApontamentoHoras2Entity|array|null|object find($id = null)
 * @method UsuarioApontamentoHoras2Entity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioApontamentoHoras2Entity|array|null|object first()
 */
class UsuarioApontamentoHoras2Model extends Model
{
    protected $table            = 'usuarios_apontamentos_horas_2';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioApontamentoHoras2Entity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'id_old',
        'data_hora',
        'turno_evento',
        'numero_turno',
        'data_hora_entrada',
        'tipo_evento_entrada',
        'data_hora_saida',
        'tipo_evento_saida',
        'latitude',
        'longitude',
        'saldo_horas',
        'saldo_horas_2',
        'banco_horas',
        'descontos_folha',
        'modo_automatico',
        'entrada_automatica',
        'saida_automatica',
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
        'id_old' => ['is_natural_no_zero', 'max_length[11]'],
        'data_hora' => ['required', 'valid_date'],
        'turno_evento' => ['required', 'exact_length[2]'],
        'numero_turno' => ['integer', 'max_length[1]'],
        'data_hora_entrada' => ['required', 'valid_date'],
        'tipo_evento_entrada' => ['required', 'exact_length[2]'],
        'data_hora_saida' => ['valid_date'],
        'tipo_evento_saida' => ['exact_length[2]'],
        'latitude' => ['decimal', 'max_length[7]'],
        'longitude' => ['decimal', 'max_length[7]'],
        'saldo_horas' => [],
        'saldo_horas_2' => [],
        'banco_horas' => [],
        'descontos_folha' => [],
        'modo_automatico' => ['integer', 'max_length[1]'],
        'entrada_automatica' => ['integer', 'max_length[1]'],
        'saida_automatica' => ['integer', 'max_length[1]'],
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
