<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaOrdemServicoAlunoTrait;
use App\Models\EducacaoInclusivaAlunoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao_escola
 * @property int|null $id_os_aluno
 * @property int|null $id_aluno
 * @property string $aluno
 * @property string $nome_aluno
 * @property int|null $id_aluno_curso
 * @property int|null $id_curso
 * @property null|string $curso
 * @property int|null $id_disciplina
 * @property null|string $disciplina
 * @property null|string $hipotese_diagnostica
 * @property string $modulo
 * @property string $status
 * @property Time|null $data_inicio
 * @property Time|null $data_termino
 * @property Time|null $data_recesso
 * @property float|null $media_semestral
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaAlunoEntity|array|null $aluno_entity
 */
class EducacaoInclusivaMatriculadoEntity extends Entity
{
    use EducacaoInclusivaOrdemServicoAlunoTrait;

    protected $datamap = ['nome_aluno' => 'aluno'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao_escola' => 'int',
        'id_os_aluno' => '?int',
        'id_aluno' => '?int',
        'aluno' => 'string',
        'id_aluno_curso' => '?int',
        'id_curso' => '?int',
        'curso' => '?string',
        'id_disciplina' => '?int',
        'disciplina' => '?string',
        'hipotese_diagnostica' => '?string',
        'modulo' => 'string',
        'status' => 'string',
        'data_inicio' => '?datetime',
        'data_termino' => '?datetime',
        'data_recesso' => '?datetime',
        'media_semestral' => '?float',
    ];

    /**
     * @todo Substituir campo "aluno" por "nome_aluno" ou "assinatura_aluno" para evitar conflitos
     * @return EducacaoInclusivaAlunoEntity|array|null
     */
    public function getAlunoEntity(): EducacaoInclusivaAlunoEntity|array|null
    {
        return $this->id_aluno ? (new EducacaoInclusivaAlunoModel)->find($this->id_aluno) : null;
    }
}
