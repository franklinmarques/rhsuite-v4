<?php

namespace App\Models;

use App\Entities\IcomApontamentoEntity;
use CodeIgniter\Model;

/**
 * @method IcomApontamentoEntity|array|null|object find($id = null)
 * @method IcomApontamentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomApontamentoEntity|array|null|object first()
 */
class IcomApontamentoModel extends Model
{
    protected $table            = 'icom_apontamentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomApontamentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocado',
        'data',
        'tipo_evento',
        'modo_acesso',
        'tipo_evento_entrada',
        'tipo_evento_saida',
        'folga',
        'horario_especial',
        'horario_fracionado',
        'horario_entrada_especial',
        'horario_saida_especial',
        'qtde_horas_diarias',
        'qtde_minutos_folga',
        'horario_entrada_especial_2',
        'horario_saida_especial_2',
        'qtde_horas_diarias_2',
        'qtde_minutos_folga_2',
        'horario_entrada_especial_3',
        'horario_saida_especial_3',
        'qtde_horas_diarias_3',
        'qtde_minutos_folga_3',
        'horario_entrada',
        'horario_intervalo',
        'horario_retorno',
        'horario_saida',
        'hora_extra',
        'desconto_folha',
        'desconto_folha_saida',
        'credito_folha',
        'banco_horas',
        'saldo_banco_horas',
        'saida_banco_horas',
        'observacoes',
        'tipo_evento_2',
        'modo_acesso_2',
        'tipo_evento_entrada_2',
        'tipo_evento_saida_2',
        'horario_entrada_2',
        'horario_intervalo_2',
        'horario_retorno_2',
        'horario_saida_2',
        'desconto_folha_2',
        'desconto_folha_saida_2',
        'credito_folha_2',
        'saldo_banco_horas_2',
        'saida_banco_horas_2',
        'observacoes_2',
        'tipo_evento_3',
        'modo_acesso_3',
        'tipo_evento_entrada_3',
        'tipo_evento_saida_3',
        'horario_entrada_3',
        'horario_intervalo_3',
        'horario_retorno_3',
        'horario_saida_3',
        'desconto_folha_3',
        'desconto_folha_saida_3',
        'credito_folha_3',
        'saldo_banco_horas_3',
        'saida_banco_horas_3',
        'observacoes_3',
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
        'id_alocado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'tipo_evento' => ['required', 'exact_length[2]'],
        'modo_acesso' => ['exact_length[1]'],
        'tipo_evento_entrada' => ['exact_length[2]'],
        'tipo_evento_saida' => ['exact_length[2]'],
        'folga' => ['integer', 'max_length[1]'],
        'horario_especial' => ['integer', 'max_length[1]'],
        'horario_fracionado' => ['integer', 'max_length[1]'],
        'horario_entrada_especial' => [],
        'horario_saida_especial' => [],
        'qtde_horas_diarias' => [],
        'qtde_minutos_folga' => [],
        'horario_entrada_especial_2' => [],
        'horario_saida_especial_2' => [],
        'qtde_horas_diarias_2' => [],
        'qtde_minutos_folga_2' => [],
        'horario_entrada_especial_3' => [],
        'horario_saida_especial_3' => [],
        'qtde_horas_diarias_3' => [],
        'qtde_minutos_folga_3' => [],
        'horario_entrada' => [],
        'horario_intervalo' => [],
        'horario_retorno' => [],
        'horario_saida' => [],
        'hora_extra' => [],
        'desconto_folha' => [],
        'desconto_folha_saida' => [],
        'credito_folha' => [],
        'banco_horas' => [],
        'saldo_banco_horas' => [],
        'saida_banco_horas' => [],
        'observacoes' => [],
        'tipo_evento_2' => ['exact_length[2]'],
        'modo_acesso_2' => ['exact_length[1]'],
        'tipo_evento_entrada_2' => ['exact_length[2]'],
        'tipo_evento_saida_2' => ['exact_length[2]'],
        'horario_entrada_2' => [],
        'horario_intervalo_2' => [],
        'horario_retorno_2' => [],
        'horario_saida_2' => [],
        'desconto_folha_2' => [],
        'desconto_folha_saida_2' => [],
        'credito_folha_2' => [],
        'saldo_banco_horas_2' => [],
        'saida_banco_horas_2' => [],
        'observacoes_2' => [],
        'tipo_evento_3' => ['exact_length[2]'],
        'modo_acesso_3' => ['exact_length[1]'],
        'tipo_evento_entrada_3' => ['exact_length[2]'],
        'tipo_evento_saida_3' => ['exact_length[2]'],
        'horario_entrada_3' => [],
        'horario_intervalo_3' => [],
        'horario_retorno_3' => [],
        'horario_saida_3' => [],
        'desconto_folha_3' => [],
        'desconto_folha_saida_3' => [],
        'credito_folha_3' => [],
        'saldo_banco_horas_3' => [],
        'saida_banco_horas_3' => [],
        'observacoes_3' => [],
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
