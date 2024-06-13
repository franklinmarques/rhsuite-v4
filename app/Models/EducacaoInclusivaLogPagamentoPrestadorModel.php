<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaLogPagamentoPrestadorEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaLogPagamentoPrestadorEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaLogPagamentoPrestadorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaLogPagamentoPrestadorEntity|array|null|object first()
 */
class EducacaoInclusivaLogPagamentoPrestadorModel extends Model
{
    protected $table            = 'ei_log_pagamento_prestador';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaLogPagamentoPrestadorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'data',
        'mes_faturamento',
        'id_usuario',
        'nome_usuario',
        'escola',
        'colaborador',
        'alunos',
        'observacoes',
        'quantidades',
        'valores',
        'valores_totais',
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
        'data' => ['required', 'valid_date'],
        'mes_faturamento' => ['integer', 'max_length[2]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome_usuario' => ['required', 'string', 'max_length[255]'],
        'escola' => ['required', 'max_length[255]'],
        'colaborador' => ['required', 'max_length[255]'],
        'alunos' => [],
        'observacoes' => [],
        'quantidades' => [],
        'valores' => [],
        'valores_totais' => [],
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
