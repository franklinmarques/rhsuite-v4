<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaValorFaturamentoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaValorFaturamentoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaValorFaturamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaValorFaturamentoEntity|array|null|object first()
 */
class EducacaoInclusivaValorFaturamentoModel extends Model
{
    protected $table            = 'ei_valores_faturamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaValorFaturamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_contrato',
        'ano',
        'semestre',
        'id_cargo',
        'id_funcao',
        'qtde_horas',
        'valor',
        'valor_pagamento',
        'valor2',
        'valor_pagamento2',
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
        'id_contrato' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'ano' => ['required', 'integer', 'max_length[4]'],
        'semestre' => ['required', 'integer', 'max_length[1]'],
        'id_cargo' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'qtde_horas' => ['decimal', 'max_length[10]'],
        'valor' => ['decimal', 'max_length[10]'],
        'valor_pagamento' => ['decimal', 'max_length[10]'],
        'valor2' => ['decimal', 'max_length[10]'],
        'valor_pagamento2' => ['decimal', 'max_length[10]'],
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
