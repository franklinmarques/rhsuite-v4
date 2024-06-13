<?php

namespace App\Entities;

use App\Entities\Relations\JobDesriptorTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_descritor
 * @property int $id_usuario
 * @property null|string $sumario
 * @property null|string $formacao_experiencia
 * @property null|string $condicoes_gerais_exercicio
 * @property null|string $codigo_internacional_ciuo88
 * @property null|string $notas
 * @property null|string $recursos_trabalho
 * @property null|string $atividades
 * @property null|string $responsabilidades
 * @property null|string $conhecimentos_habilidades
 * @property null|string $habilidades_basicas
 * @property null|string $habilidades_intermediarias
 * @property null|string $habilidades_avancadas
 * @property null|string $ambiente_trabalho
 * @property null|string $condicoes_trabalho
 * @property null|string $esforcos_fisicos
 * @property null|string $grau_autonomia
 * @property null|string $grau_complexidade
 * @property null|string $grau_iniciativa
 * @property null|string $competencias_tecnicas
 * @property null|string $competencias_comportamentais
 * @property null|string $tempo_experiencia
 * @property null|string $formacao_minima
 * @property null|string $formacao_plena
 * @property null|string $esforcos_mentais
 * @property null|string $grau_pressao
 * @property null|string $campo_livre1
 * @property null|string $campo_livre2
 * @property null|string $campo_livre3
 * @property null|string $campo_livre4
 * @property null|string $campo_livre5
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class JobDescriptorRespondenteEntity extends Entity
{
    use JobDesriptorTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_descritor' => 'int',
        'id_usuario' => 'int',
        'sumario' => '?string',
        'formacao_experiencia' => '?string',
        'condicoes_gerais_exercicio' => '?string',
        'codigo_internacional_ciuo88' => '?string',
        'notas' => '?string',
        'recursos_trabalho' => '?string',
        'atividades' => '?string',
        'responsabilidades' => '?string',
        'conhecimentos_habilidades' => '?string',
        'habilidades_basicas' => '?string',
        'habilidades_intermediarias' => '?string',
        'habilidades_avancadas' => '?string',
        'ambiente_trabalho' => '?string',
        'condicoes_trabalho' => '?string',
        'esforcos_fisicos' => '?string',
        'grau_autonomia' => '?string',
        'grau_complexidade' => '?string',
        'grau_iniciativa' => '?string',
        'competencias_tecnicas' => '?string',
        'competencias_comportamentais' => '?string',
        'tempo_experiencia' => '?string',
        'formacao_minima' => '?string',
        'formacao_plena' => '?string',
        'esforcos_mentais' => '?string',
        'grau_pressao' => '?string',
        'campo_livre1' => '?string',
        'campo_livre2' => '?string',
        'campo_livre3' => '?string',
        'campo_livre4' => '?string',
        'campo_livre5' => '?string',
    ];
}
