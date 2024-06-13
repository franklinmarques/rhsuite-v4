<?php

namespace App\Models;

use App\Entities\JobDescriptorConsolidadoEntity;
use CodeIgniter\Model;

/**
 * @method JobDescriptorConsolidadoEntity|array|null|object find($id = null)
 * @method JobDescriptorConsolidadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method JobDescriptorConsolidadoEntity|array|null|object first()
 */
class JobDescriptorConsolidadoModel extends Model
{
    protected $table            = 'job_descriptor_consolidados';
    protected $primaryKey       = 'id_descritor';
    protected $useAutoIncrement = false;
    protected $returnType       = JobDescriptorConsolidadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_descritor',
        'sumario',
        'formacao_experiencia',
        'condicoes_gerais_exercicio',
        'codigo_internacional_ciuo88',
        'notas',
        'recursos_trabalho',
        'atividades',
        'responsabilidades',
        'conhecimentos_habilidades',
        'habilidades_basicas',
        'habilidades_intermediarias',
        'habilidades_avancadas',
        'ambiente_trabalho',
        'condicoes_trabalho',
        'esforcos_fisicos',
        'grau_autonomia',
        'grau_complexidade',
        'grau_iniciativa',
        'competencias_tecnicas',
        'competencias_comportamentais',
        'tempo_experiencia',
        'formacao_minima',
        'formacao_plena',
        'esforcos_mentais',
        'grau_pressao',
        'campo_livre1',
        'campo_livre2',
        'campo_livre3',
        'campo_livre4',
        'campo_livre5',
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
        'id_descritor' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'sumario' => ['max_length[4294967295]'],
        'formacao_experiencia' => ['max_length[4294967295]'],
        'condicoes_gerais_exercicio' => ['max_length[4294967295]'],
        'codigo_internacional_ciuo88' => ['max_length[4294967295]'],
        'notas' => ['max_length[4294967295]'],
        'recursos_trabalho' => ['max_length[4294967295]'],
        'atividades' => ['max_length[4294967295]'],
        'responsabilidades' => ['max_length[4294967295]'],
        'conhecimentos_habilidades' => ['max_length[4294967295]'],
        'habilidades_basicas' => ['max_length[4294967295]'],
        'habilidades_intermediarias' => ['max_length[4294967295]'],
        'habilidades_avancadas' => ['max_length[4294967295]'],
        'ambiente_trabalho' => ['max_length[4294967295]'],
        'condicoes_trabalho' => ['max_length[4294967295]'],
        'esforcos_fisicos' => ['max_length[4294967295]'],
        'grau_autonomia' => ['max_length[4294967295]'],
        'grau_complexidade' => ['max_length[4294967295]'],
        'grau_iniciativa' => ['max_length[4294967295]'],
        'competencias_tecnicas' => ['max_length[4294967295]'],
        'competencias_comportamentais' => ['max_length[4294967295]'],
        'tempo_experiencia' => ['max_length[4294967295]'],
        'formacao_minima' => ['max_length[4294967295]'],
        'formacao_plena' => ['max_length[4294967295]'],
        'esforcos_mentais' => ['max_length[4294967295]'],
        'grau_pressao' => ['max_length[4294967295]'],
        'campo_livre1' => ['max_length[4294967295]'],
        'campo_livre2' => ['max_length[4294967295]'],
        'campo_livre3' => ['max_length[4294967295]'],
        'campo_livre4' => ['max_length[4294967295]'],
        'campo_livre5' => ['max_length[4294967295]'],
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
