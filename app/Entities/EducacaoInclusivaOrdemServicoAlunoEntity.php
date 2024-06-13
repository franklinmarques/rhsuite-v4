<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlunoTrait;
use App\Entities\Relations\EducacaoInclusivaOrdemServicoEscolaTrait;
use App\Models\EducacaoInclusivaAlunoCursoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_os_escola
 * @property int $id_aluno
 * @property int $id_aluno_curso
 * @property Time|null $data_inicio
 * @property Time|null $data_termino
 * @property null|string $modulo
 * @property float|null $nota
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaAlunoCursoEntity|array|null $aluno_curso
 */
class EducacaoInclusivaOrdemServicoAlunoEntity extends Entity
{
    use EducacaoInclusivaAlunoTrait, EducacaoInclusivaOrdemServicoEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_os_escola' => 'int',
        'id_aluno' => 'int',
        'id_aluno_curso' => 'int',
        'data_inicio' => '?datetime',
        'data_termino' => '?datetime',
        'modulo' => '?string',
        'nota' => '?float',
    ];

    public function getAlunoCurso(): EducacaoInclusivaAlunoCursoEntity|array|null
    {
        return $this->id_aluno_curso ? (new EducacaoInclusivaAlunoCursoModel)->find($this->id_aluno_curso) : null;
    }
}
