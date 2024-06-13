<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoAlocadoEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoAlocadoEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoAlocadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoAlocadoEntity|array|null|object first()
 */
class ServicoTerceirizadoAlocadoModel extends Model
{
    protected $table            = 'st_alocados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoAlocadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao',
        'id_usuario',
        'nome',
        'cargo',
        'funcao',
        'id_posto',
        'tipo_horario',
        'nivel',
        'tipo_bck',
        'data_recesso',
        'data_retorno',
        'id_usuario_bck',
        'nome_bck',
        'data_desligamento',
        'id_usuario_sub',
        'nome_sub',
        'dias_acrescidos',
        'horas_acrescidas',
        'total_acrescido',
        'total_faltas',
        'total_atrasos',
        'horas_saldo',
        'horas_saldo_acumulado',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'cargo' => ['max_length[255]'],
        'funcao' => ['max_length[255]'],
        'id_posto' => ['is_natural_no_zero', 'max_length[11]'],
        'tipo_horario' => ['required', 'exact_length[1]'],
        'nivel' => ['required', 'exact_length[1]'],
        'tipo_bck' => ['exact_length[1]'],
        'data_recesso' => ['valid_date'],
        'data_retorno' => ['valid_date'],
        'id_usuario_bck' => ['is_natural_no_zero', 'max_length[11]'],
        'nome_bck' => ['string', 'max_length[255]'],
        'data_desligamento' => ['valid_date'],
        'id_usuario_sub' => ['is_natural_no_zero', 'max_length[11]'],
        'nome_sub' => ['string', 'max_length[255]'],
        'dias_acrescidos' => ['decimal', 'max_length[10]'],
        'horas_acrescidas' => ['decimal', 'max_length[10]'],
        'total_acrescido' => ['decimal', 'max_length[10]'],
        'total_faltas' => [],
        'total_atrasos' => [],
        'horas_saldo' => [],
        'horas_saldo_acumulado' => [],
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
