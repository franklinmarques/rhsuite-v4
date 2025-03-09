<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaCargoTrait;
use App\Entities\Relations\EmpresaFuncaoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use App\Models\JobDescriptorRespondenteModel;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_cargo
 * @property int $id_funcao
 * @property string $versao
 * @property Time $data
 * @property int $sumario
 * @property int $formacao_experiencia
 * @property int $condicoes_gerais_exercicio
 * @property int $codigo_internacional_ciuo88
 * @property int $notas
 * @property int $recursos_trabalho
 * @property int $atividades
 * @property int $responsabilidades
 * @property int $conhecimentos_habilidades
 * @property int $habilidades_basicas
 * @property int $habilidades_intermediarias
 * @property int $habilidades_avancadas
 * @property int $ambiente_trabalho
 * @property int $condicoes_trabalho
 * @property int $esforcos_fisicos
 * @property int $grau_autonomia
 * @property int $grau_complexidade
 * @property int $grau_iniciativa
 * @property int $competencias_tecnicas
 * @property int $competencias_comportamentais
 * @property int $tempo_experiencia
 * @property int $formacao_minima
 * @property int $formacao_plena
 * @property int $esforcos_mentais
 * @property int $grau_pressao
 * @property null|string $campo_livre1
 * @property null|string $campo_livre2
 * @property null|string $campo_livre3
 * @property null|string $campo_livre4
 * @property null|string $campo_livre5
 * @property int|null $id_versao_anterior
 * @property int|null $versao_homologada
 * @property Time|null $created_at
 * @property Time|null $updated_at
 *
 * @property-read JobDescriptorRespondenteEntity[] $respondentes
 */
class JobDescriptorEntity extends Entity
{
    use EmpresaCargoTrait, EmpresaFuncaoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_cargo' => 'int',
        'id_funcao' => 'int',
        'versao' => 'string',
        'data' => 'timestamp',
        'sumario' => 'int-bool',
        'formacao_experiencia' => 'int-bool',
        'condicoes_gerais_exercicio' => 'int-bool',
        'codigo_internacional_ciuo88' => 'int-bool',
        'notas' => 'int-bool',
        'recursos_trabalho' => 'int-bool',
        'atividades' => 'int-bool',
        'responsabilidades' => 'int-bool',
        'conhecimentos_habilidades' => 'int-bool',
        'habilidades_basicas' => 'int-bool',
        'habilidades_intermediarias' => 'int-bool',
        'habilidades_avancadas' => 'int-bool',
        'ambiente_trabalho' => 'int-bool',
        'condicoes_trabalho' => 'int-bool',
        'esforcos_fisicos' => 'int-bool',
        'grau_autonomia' => 'int-bool',
        'grau_complexidade' => 'int-bool',
        'grau_iniciativa' => 'int-bool',
        'competencias_tecnicas' => 'int-bool',
        'competencias_comportamentais' => 'int-bool',
        'tempo_experiencia' => 'int-bool',
        'formacao_minima' => 'int-bool',
        'formacao_plena' => 'int-bool',
        'esforcos_mentais' => 'int-bool',
        'grau_pressao' => 'int-bool',
        'campo_livre1' => '?string',
        'campo_livre2' => '?string',
        'campo_livre3' => '?string',
        'campo_livre4' => '?string',
        'campo_livre5' => '?string',
        'id_versao_anterior' => '?int',
        'versao_homologada' => '?int-bool',
    ];

    public function getRespondentes(): array
    {
        return (new JobDescriptorRespondenteModel)->where('id_descritor', $this->id)->findAll();
    }
}
