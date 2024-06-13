<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMedicaoMensalOldEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMedicaoMensalOldEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMedicaoMensalOldEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMedicaoMensalOldEntity|array|null|object first()
 */
class EducacaoInclusivaMedicaoMensalOldModel extends Model
{
    protected $table            = 'ei_medicao_mensal_old';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMedicaoMensalOldEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'depto',
        'id_diretoria',
        'id_supervisor',
        'ano',
        'semestre',
        'total_escolas_mes1',
        'total_escolas_mes2',
        'total_escolas_mes3',
        'total_escolas_mes4',
        'total_escolas_mes5',
        'total_escolas_mes6',
        'total_escolas_mes7',
        'total_alunos_mes1',
        'total_alunos_mes2',
        'total_alunos_mes3',
        'total_alunos_mes4',
        'total_alunos_mes5',
        'total_alunos_mes6',
        'total_alunos_mes7',
        'total_horas_mes1',
        'total_horas_mes2',
        'total_horas_mes3',
        'total_horas_mes4',
        'total_horas_mes5',
        'total_horas_mes6',
        'total_horas_mes7',
        'valor_total_mes1',
        'valor_total_mes2',
        'valor_total_mes3',
        'valor_total_mes4',
        'valor_total_mes5',
        'valor_total_mes6',
        'valor_total_mes7',
        'observacoes_mes1',
        'observacoes_mes2',
        'observacoes_mes3',
        'observacoes_mes4',
        'observacoes_mes5',
        'observacoes_mes6',
        'observacoes_mes7',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'depto' => ['required', 'max_length[255]'],
        'id_diretoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_supervisor' => ['is_natural_no_zero', 'max_length[11]'],
        'ano' => ['required', 'integer', 'max_length[4]'],
        'semestre' => ['required', 'integer', 'max_length[1]'],
        'total_escolas_mes1' => ['integer', 'max_length[11]'],
        'total_escolas_mes2' => ['integer', 'max_length[11]'],
        'total_escolas_mes3' => ['integer', 'max_length[11]'],
        'total_escolas_mes4' => ['integer', 'max_length[11]'],
        'total_escolas_mes5' => ['integer', 'max_length[11]'],
        'total_escolas_mes6' => ['integer', 'max_length[11]'],
        'total_escolas_mes7' => ['integer', 'max_length[11]'],
        'total_alunos_mes1' => ['integer', 'max_length[11]'],
        'total_alunos_mes2' => ['integer', 'max_length[11]'],
        'total_alunos_mes3' => ['integer', 'max_length[11]'],
        'total_alunos_mes4' => ['integer', 'max_length[11]'],
        'total_alunos_mes5' => ['integer', 'max_length[11]'],
        'total_alunos_mes6' => ['integer', 'max_length[11]'],
        'total_alunos_mes7' => ['integer', 'max_length[11]'],
        'total_horas_mes1' => ['max_length[12]'],
        'total_horas_mes2' => ['max_length[12]'],
        'total_horas_mes3' => ['max_length[12]'],
        'total_horas_mes4' => ['max_length[12]'],
        'total_horas_mes5' => ['max_length[12]'],
        'total_horas_mes6' => ['max_length[12]'],
        'total_horas_mes7' => ['max_length[12]'],
        'valor_total_mes1' => ['decimal', 'max_length[10]'],
        'valor_total_mes2' => ['decimal', 'max_length[10]'],
        'valor_total_mes3' => ['decimal', 'max_length[10]'],
        'valor_total_mes4' => ['decimal', 'max_length[10]'],
        'valor_total_mes5' => ['decimal', 'max_length[10]'],
        'valor_total_mes6' => ['decimal', 'max_length[10]'],
        'valor_total_mes7' => ['decimal', 'max_length[10]'],
        'observacoes_mes1' => [],
        'observacoes_mes2' => [],
        'observacoes_mes3' => [],
        'observacoes_mes4' => [],
        'observacoes_mes5' => [],
        'observacoes_mes6' => [],
        'observacoes_mes7' => [],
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
