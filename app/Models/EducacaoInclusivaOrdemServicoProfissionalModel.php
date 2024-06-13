<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaOrdemServicoProfissionalEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaOrdemServicoProfissionalEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaOrdemServicoProfissionalEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaOrdemServicoProfissionalEntity|array|null|object first()
 */
class EducacaoInclusivaOrdemServicoProfissionalModel extends Model
{
    protected $table            = 'ei_ordens_servico_profissionais';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaOrdemServicoProfissionalEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_os_escola',
        'id_usuario',
        'id_supervisor',
        'id_usuario_sub1',
        'data_substituicao1',
        'id_usuario_sub2',
        'data_substituicao2',
        'id_departamento',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'id_funcao_2m',
        'id_funcao_3m',
        'id_funcao_1t',
        'id_funcao_2t',
        'id_funcao_3t',
        'id_funcao_1n',
        'id_funcao_2n',
        'id_funcao_3n',
        'municipio',
        'valor_hora',
        'qtde_dias',
        'qtde_semanas',
        'horas_diarias',
        'horas_semanais',
        'horas_mensais',
        'horas_semestre',
        'faturamento_semestral_projetado',
        'desconto_mensal_1',
        'desconto_mensal_2',
        'desconto_mensal_3',
        'desconto_mensal_4',
        'desconto_mensal_5',
        'valor_hora_operacional',
        'valor_hora_operacional_2',
        'valor_hora_operacional_3',
        'valor_hora_operacional_1t',
        'valor_hora_operacional_2t',
        'valor_hora_operacional_3t',
        'valor_hora_operacional_1n',
        'valor_hora_operacional_2n',
        'valor_hora_operacional_3n',
        'valor_mensal_1',
        'valor_mensal_2',
        'valor_mensal_3',
        'valor_mensal_4',
        'valor_mensal_5',
        'valor_mensal_6',
        'desconto_mensal_6',
        'valor_hora_mensal',
        'desconto_mensal_sub1_1',
        'desconto_mensal_sub1_2',
        'desconto_mensal_sub1_3',
        'desconto_mensal_sub1_4',
        'desconto_mensal_sub1_5',
        'desconto_mensal_sub1_6',
        'desconto_mensal_sub2_1',
        'desconto_mensal_sub2_2',
        'desconto_mensal_sub2_3',
        'desconto_mensal_sub2_4',
        'desconto_mensal_sub2_5',
        'desconto_mensal_sub2_6',
        'horas_mensais_custo',
        'horas_mensais_custo_2',
        'horas_mensais_custo_3',
        'horas_mensais_custo_1t',
        'horas_mensais_custo_2t',
        'horas_mensais_custo_3t',
        'horas_mensais_custo_1n',
        'horas_mensais_custo_2n',
        'horas_mensais_custo_3n',
        'data_inicio_contrato',
        'data_termino_contrato',
        'pagamento_inicio',
        'pagamento_reajuste',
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
        'id_os_escola' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_supervisor' => ['is_natural_no_zero', 'max_length[11]'],
        'id_usuario_sub1' => ['is_natural_no_zero', 'max_length[11]'],
        'data_substituicao1' => ['valid_date'],
        'id_usuario_sub2' => ['is_natural_no_zero', 'max_length[11]'],
        'data_substituicao2' => ['valid_date'],
        'id_departamento' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'id_cargo' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_2m' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_3m' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_1t' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_2t' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_3t' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_1n' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_2n' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_3n' => ['is_natural_no_zero', 'max_length[11]'],
        'municipio' => ['max_length[255]'],
        'valor_hora' => ['decimal', 'max_length[10]'],
        'qtde_dias' => ['integer', 'max_length[4]'],
        'qtde_semanas' => ['integer', 'max_length[1]'],
        'horas_diarias' => ['decimal', 'max_length[5]'],
        'horas_semanais' => ['decimal', 'max_length[5]'],
        'horas_mensais' => ['decimal', 'max_length[6]'],
        'horas_semestre' => ['decimal', 'max_length[10]'],
        'faturamento_semestral_projetado' => ['decimal', 'max_length[10]'],
        'desconto_mensal_1' => ['required', 'decimal', 'max_length[6]'],
        'desconto_mensal_2' => ['required', 'decimal', 'max_length[6]'],
        'desconto_mensal_3' => ['required', 'decimal', 'max_length[6]'],
        'desconto_mensal_4' => ['required', 'decimal', 'max_length[6]'],
        'desconto_mensal_5' => ['required', 'decimal', 'max_length[6]'],
        'valor_hora_operacional' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_2' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_3' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_1t' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_2t' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_3t' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_1n' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_2n' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional_3n' => ['decimal', 'max_length[10]'],
        'valor_mensal_1' => ['decimal', 'max_length[10]'],
        'valor_mensal_2' => ['decimal', 'max_length[10]'],
        'valor_mensal_3' => ['decimal', 'max_length[10]'],
        'valor_mensal_4' => ['decimal', 'max_length[10]'],
        'valor_mensal_5' => ['decimal', 'max_length[10]'],
        'valor_mensal_6' => ['decimal', 'max_length[10]'],
        'desconto_mensal_6' => ['required', 'decimal', 'max_length[6]'],
        'valor_hora_mensal' => ['decimal', 'max_length[10]'],
        'desconto_mensal_sub1_1' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub1_2' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub1_3' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub1_4' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub1_5' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub1_6' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub2_1' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub2_2' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub2_3' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub2_4' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub2_5' => ['required', 'decimal', 'max_length[10]'],
        'desconto_mensal_sub2_6' => ['required', 'decimal', 'max_length[10]'],
        'horas_mensais_custo' => [],
        'horas_mensais_custo_2' => [],
        'horas_mensais_custo_3' => [],
        'horas_mensais_custo_1t' => [],
        'horas_mensais_custo_2t' => [],
        'horas_mensais_custo_3t' => [],
        'horas_mensais_custo_1n' => [],
        'horas_mensais_custo_2n' => [],
        'horas_mensais_custo_3n' => [],
        'data_inicio_contrato' => ['valid_date'],
        'data_termino_contrato' => ['valid_date'],
        'pagamento_inicio' => ['decimal', 'max_length[10]'],
        'pagamento_reajuste' => ['decimal', 'max_length[10]'],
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
