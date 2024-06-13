<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaOrdemServicoAlunoEntity;
use App\Models\EducacaoInclusivaOrdemServicoAlunoModel;

/**
 * @property int|null $id_os_aluno
 * @property-read EducacaoInclusivaOrdemServicoAlunoEntity|array|null $ordem_servico_aluno
 */
trait EducacaoInclusivaOrdemServicoAlunoTrait
{
    public function getOrdemServicoAluno(): EducacaoInclusivaOrdemServicoAlunoEntity|array|null
    {
        return $this->id_os_aluno ? (new EducacaoInclusivaOrdemServicoAlunoModel)->find($this->id_os_aluno) : null;
    }
}
