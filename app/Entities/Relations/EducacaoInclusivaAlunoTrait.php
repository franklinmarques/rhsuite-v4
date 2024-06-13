<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaAlunoEntity;
use App\Models\EducacaoInclusivaAlunoModel;

/**
 * @property int|null $id_aluno
 * @property-read EducacaoInclusivaAlunoEntity|array|null $aluno
 */
trait EducacaoInclusivaAlunoTrait
{
    public function getAluno(): EducacaoInclusivaAlunoEntity|array|null
    {
        return $this->id_aluno ? (new EducacaoInclusivaAlunoModel)->find($this->id_aluno) : null;
    }
}
