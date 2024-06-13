<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlunoTrait;
use App\Entities\Relations\EducacaoInclusivaCursoTrait;
use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_aluno
 * @property int $id_curso
 * @property int $id_escola
 * @property int $qtde_semestre
 * @property string $semestre_inicial
 * @property null|string $semestre_final
 * @property float|null $nota_geral
 * @property int|null $status_ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaAlunoCursoEntity extends Entity
{
    use EducacaoInclusivaAlunoTrait, EducacaoInclusivaCursoTrait, EducacaoInclusivaEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_aluno' => 'int',
        'id_curso' => 'int',
        'id_escola' => 'int',
        'qtde_semestre' => 'int',
        'semestre_inicial' => 'string',
        'semestre_final' => '?string',
        'nota_geral' => '?float',
        'status_ativo' => '?int',
    ];
}
