<?php

namespace App\Models;

use App\Entities\IcomPostoEntity;
use CodeIgniter\Model;

/**
 * @method IcomPostoEntity|array|null|object find($id = null)
 * @method IcomPostoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomPostoEntity|array|null|object first()
 */
class IcomPostoModel extends Model
{
    protected $table            = 'icom_postos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomPostoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_setor',
        'id_supervisor',
        'id_usuario',
        'id_funcao',
        'categoria',
        'matricula',
        'endereco_ip1',
        'endereco_ip2',
        'valor_hora_mei',
        'qtde_horas_mei',
        'qtde_horas_dia_mei',
        'valor_mes_clt',
        'qtde_meses_clt',
        'qtde_horas_dia_clt',
        'dia_semana',
        'horario_entrada',
        'horario_intervalo',
        'horario_retorno',
        'horario_saida',
        'horas_dia',
        'minutos_descanso_dia',
        'dia_semana_extra_1',
        'horario_entrada_extra_1',
        'horario_intervalo_extra_1',
        'horario_retorno_extra_1',
        'horario_saida_extra_1',
        'horas_dia_extra_1',
        'minutos_descanso_dia_extra_1',
        'dia_semana_extra_2',
        'horario_entrada_extra_2',
        'horario_intervalo_extra_2',
        'horario_retorno_extra_2',
        'horario_saida_extra_2',
        'horas_dia_extra_2',
        'minutos_descanso_dia_extra_2',
        'data_edicao',
        'tipo_ultimo_evento',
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
        'id_setor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_supervisor' => ['is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'categoria' => ['required', 'exact_length[3]'],
        'matricula' => ['integer', 'max_length[11]'],
        'endereco_ip1' => ['max_length[255]'],
        'endereco_ip2' => ['max_length[255]'],
        'valor_hora_mei' => ['decimal', 'max_length[10]'],
        'qtde_horas_mei' => [],
        'qtde_horas_dia_mei' => [],
        'valor_mes_clt' => ['decimal', 'max_length[10]'],
        'qtde_meses_clt' => [],
        'qtde_horas_dia_clt' => [],
        'dia_semana' => ['max_length[17]'],
        'horario_entrada' => [],
        'horario_intervalo' => [],
        'horario_retorno' => [],
        'horario_saida' => [],
        'horas_dia' => [],
        'minutos_descanso_dia' => [],
        'dia_semana_extra_1' => ['max_length[17]'],
        'horario_entrada_extra_1' => [],
        'horario_intervalo_extra_1' => [],
        'horario_retorno_extra_1' => [],
        'horario_saida_extra_1' => [],
        'horas_dia_extra_1' => [],
        'minutos_descanso_dia_extra_1' => [],
        'dia_semana_extra_2' => ['max_length[17]'],
        'horario_entrada_extra_2' => [],
        'horario_intervalo_extra_2' => [],
        'horario_retorno_extra_2' => [],
        'horario_saida_extra_2' => [],
        'horas_dia_extra_2' => [],
        'minutos_descanso_dia_extra_2' => [],
        'data_edicao' => ['valid_date'],
        'tipo_ultimo_evento' => ['exact_length[1]'],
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
