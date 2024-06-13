<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaOrdemServicoHorarioEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaOrdemServicoHorarioEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaOrdemServicoHorarioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaOrdemServicoHorarioEntity|array|null|object first()
 */
class EducacaoInclusivaOrdemServicoHorarioModel extends Model
{
    protected $table            = 'ei_ordens_servico_horarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaOrdemServicoHorarioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_os_profissional',
        'id_funcao',
        'id_os_profissional_sub1',
        'id_funcao_sub1',
        'data_substituicao1',
        'id_os_profissional_sub2',
        'id_funcao_sub2',
        'data_substituicao2',
        'dia_semana',
        'periodo',
        'horario_inicio',
        'horario_termino',
        'total_dias_mes1',
        'total_dias_mes2',
        'total_dias_mes3',
        'total_dias_mes4',
        'total_dias_mes5',
        'total_dias_mes6',
        'valor_hora',
        'horas_diarias',
        'qtde_dias',
        'horas_semanais',
        'qtde_semanas',
        'horas_mensais',
        'horas_semestre',
        'valor_hora_mensal',
        'valor_hora_operacional',
        'horas_mensais_custo',
        'data_inicio_contrato',
        'data_termino_contrato',
        'desconto_mensal_1',
        'desconto_mensal_2',
        'desconto_mensal_3',
        'desconto_mensal_4',
        'desconto_mensal_5',
        'desconto_mensal_6',
        'valor_mensal_1',
        'valor_mensal_2',
        'valor_mensal_3',
        'valor_mensal_4',
        'valor_mensal_5',
        'valor_mensal_6',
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
        'id_os_profissional' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
        'id_os_profissional_sub1' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_sub1' => ['is_natural_no_zero', 'max_length[11]'],
        'data_substituicao1' => ['valid_date'],
        'id_os_profissional_sub2' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao_sub2' => ['is_natural_no_zero', 'max_length[11]'],
        'data_substituicao2' => ['valid_date'],
        'dia_semana' => ['integer', 'max_length[1]'],
        'periodo' => ['integer', 'max_length[1]'],
        'horario_inicio' => [],
        'horario_termino' => [],
        'total_dias_mes1' => ['integer', 'max_length[1]'],
        'total_dias_mes2' => ['integer', 'max_length[1]'],
        'total_dias_mes3' => ['integer', 'max_length[1]'],
        'total_dias_mes4' => ['integer', 'max_length[1]'],
        'total_dias_mes5' => ['integer', 'max_length[1]'],
        'total_dias_mes6' => ['integer', 'max_length[1]'],
        'valor_hora' => ['decimal', 'max_length[10]'],
        'horas_diarias' => ['decimal', 'max_length[5]'],
        'qtde_dias' => ['integer', 'max_length[4]'],
        'horas_semanais' => ['decimal', 'max_length[5]'],
        'qtde_semanas' => ['integer', 'max_length[1]'],
        'horas_mensais' => ['decimal', 'max_length[6]'],
        'horas_semestre' => ['decimal', 'max_length[10]'],
        'valor_hora_mensal' => ['decimal', 'max_length[10]'],
        'valor_hora_operacional' => ['decimal', 'max_length[10]'],
        'horas_mensais_custo' => [],
        'data_inicio_contrato' => ['valid_date'],
        'data_termino_contrato' => ['valid_date'],
        'desconto_mensal_1' => ['decimal', 'max_length[6]'],
        'desconto_mensal_2' => ['decimal', 'max_length[6]'],
        'desconto_mensal_3' => ['decimal', 'max_length[6]'],
        'desconto_mensal_4' => ['decimal', 'max_length[6]'],
        'desconto_mensal_5' => ['decimal', 'max_length[6]'],
        'desconto_mensal_6' => ['decimal', 'max_length[6]'],
        'valor_mensal_1' => ['decimal', 'max_length[10]'],
        'valor_mensal_2' => ['decimal', 'max_length[10]'],
        'valor_mensal_3' => ['decimal', 'max_length[10]'],
        'valor_mensal_4' => ['decimal', 'max_length[10]'],
        'valor_mensal_5' => ['decimal', 'max_length[10]'],
        'valor_mensal_6' => ['decimal', 'max_length[10]'],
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
