<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoAlocacaoFeriadoEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoAlocacaoFeriadoEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoAlocacaoFeriadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoAlocacaoFeriadoEntity|array|null|object first()
 */
class ServicoTerceirizadoAlocacaoFeriadoModel extends Model
{
    protected $table            = 'st_alocacoes_feriados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoAlocacaoFeriadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao',
        'data',
        'status',
        'qtde_novos_processos',
        'qtde_analistas',
        'qtde_processos_analisados',
        'qtde_pagamentos',
        'qtde_linhas_analisadas',
        'qtde_retornos',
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
        'id_alocacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'status' => ['exact_length[2]'],
        'qtde_novos_processos' => ['integer', 'max_length[11]'],
        'qtde_analistas' => ['integer', 'max_length[11]'],
        'qtde_processos_analisados' => ['integer', 'max_length[11]'],
        'qtde_pagamentos' => ['integer', 'max_length[11]'],
        'qtde_linhas_analisadas' => ['integer', 'max_length[11]'],
        'qtde_retornos' => ['integer', 'max_length[11]'],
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
