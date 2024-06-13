<?php

namespace App\Models;

use App\Entities\JobDescriptorRespondenteEntity;
use CodeIgniter\Model;

/**
 * @method JobDescriptorRespondenteEntity|array|null|object find($id = null)
 * @method JobDescriptorRespondenteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method JobDescriptorRespondenteEntity|array|null|object first()
 */
class JobDescriptorRespondenteModel extends Model
{
    protected $table            = 'job_descriptor_respondentes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = JobDescriptorRespondenteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_descritor',
        'id_usuario',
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
        'id_descritor' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'sumario' => [],
        'formacao_experiencia' => [],
        'condicoes_gerais_exercicio' => [],
        'codigo_internacional_ciuo88' => [],
        'notas' => [],
        'recursos_trabalho' => [],
        'atividades' => [],
        'responsabilidades' => [],
        'conhecimentos_habilidades' => [],
        'habilidades_basicas' => [],
        'habilidades_intermediarias' => [],
        'habilidades_avancadas' => [],
        'ambiente_trabalho' => [],
        'condicoes_trabalho' => [],
        'esforcos_fisicos' => [],
        'grau_autonomia' => [],
        'grau_complexidade' => [],
        'grau_iniciativa' => [],
        'competencias_tecnicas' => [],
        'competencias_comportamentais' => [],
        'tempo_experiencia' => [],
        'formacao_minima' => [],
        'formacao_plena' => [],
        'esforcos_mentais' => [],
        'grau_pressao' => [],
        'campo_livre1' => [],
        'campo_livre2' => [],
        'campo_livre3' => [],
        'campo_livre4' => [],
        'campo_livre5' => [],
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
