<?php

namespace App\Models;

use App\Entities\IcomSessaoLibrasEntity;
use CodeIgniter\Model;

/**
 * @method IcomSessaoLibrasEntity|array|null|object find($id = null)
 * @method IcomSessaoLibrasEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomSessaoLibrasEntity|array|null|object first()
 */
class IcomSessaoLibrasModel extends Model
{
    protected $table            = 'icom_sessoes_libras';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomSessaoLibrasEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_produto',
        'id_cliente',
        'codigo_contrato',
        'data_evento',
        'id_recursao',
        'tipo_recursao',
        'data_inicio_recursao',
        'data_termino_recursao',
        'semanas_recursao',
        'qtde_recursoes',
        'horario_inicio',
        'horario_termino',
        'qtde_horas',
        'titulo_evento',
        'local_evento',
        'requisitante_evento',
        'valor_faturamento',
        'valor_desconto',
        'custo_operacional',
        'custo_impostos',
        'nota_fiscal_faturamento',
        'id_depto_prestador_servico',
        'id_profissional_alocado',
        'valor_faturamento_profissional',
        'valor_pagamento_profissional',
        'nota_fiscal_pagamento',
        'status',
        'data_criacao',
        'data_cancelamento',
        'horario_cancelamento',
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
        'id_produto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'codigo_contrato' => ['integer', 'max_length[11]'],
        'data_evento' => ['required', 'valid_date'],
        'id_recursao' => ['is_natural_no_zero', 'max_length[11]'],
        'tipo_recursao' => ['integer', 'max_length[1]'],
        'data_inicio_recursao' => ['valid_date'],
        'data_termino_recursao' => ['valid_date'],
        'semanas_recursao' => ['max_length[13]'],
        'qtde_recursoes' => ['integer', 'max_length[1]'],
        'horario_inicio' => ['required'],
        'horario_termino' => ['required'],
        'qtde_horas' => ['required', 'decimal', 'max_length[6]'],
        'titulo_evento' => ['max_length[255]'],
        'local_evento' => [],
        'requisitante_evento' => ['max_length[255]'],
        'valor_faturamento' => ['decimal', 'max_length[10]'],
        'valor_desconto' => ['decimal', 'max_length[10]'],
        'custo_operacional' => ['decimal', 'max_length[10]'],
        'custo_impostos' => ['decimal', 'max_length[10]'],
        'nota_fiscal_faturamento' => ['max_length[100]'],
        'id_depto_prestador_servico' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_profissional_alocado' => ['is_natural_no_zero', 'max_length[11]'],
        'valor_faturamento_profissional' => ['decimal', 'max_length[10]'],
        'valor_pagamento_profissional' => ['decimal', 'max_length[10]'],
        'nota_fiscal_pagamento' => ['max_length[100]'],
        'status' => ['required', 'integer', 'max_length[1]'],
        'data_criacao' => ['valid_date'],
        'data_cancelamento' => ['valid_date'],
        'horario_cancelamento' => [],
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
