<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaMapaVisitacaoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaMapaVisitacaoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaMapaVisitacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaMapaVisitacaoEntity|array|null|object first()
 */
class EducacaoInclusivaMapaVisitacaoModel extends Model
{
    protected $table            = 'ei_mapa_visitacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaMapaVisitacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_mapa_unidade',
        'tipo_atividade',
        'data_visita',
        'data_visita_anterior',
        'id_supervisor_visitante',
        'supervisor_visitante',
        'cliente',
        'municipio',
        'escola',
        'unidade_visitada',
        'prestadores_servicos_tratados',
        'coordenador_responsavel',
        'motivo_visita',
        'gastos_materiais',
        'sumario_visita',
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
        'id_mapa_unidade' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo_atividade' => ['max_length[14]'],
        'data_visita' => ['required', 'valid_date'],
        'data_visita_anterior' => ['valid_date'],
        'id_supervisor_visitante' => ['is_natural_no_zero', 'max_length[11]'],
        'supervisor_visitante' => ['max_length[255]'],
        'cliente' => ['integer', 'max_length[11]'],
        'municipio' => ['max_length[255]'],
        'escola' => ['max_length[255]'],
        'unidade_visitada' => ['integer', 'max_length[11]'],
        'prestadores_servicos_tratados' => ['max_length[255]'],
        'coordenador_responsavel' => ['integer', 'max_length[11]'],
        'motivo_visita' => ['integer', 'max_length[1]'],
        'gastos_materiais' => ['decimal', 'max_length[10]'],
        'sumario_visita' => [],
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
