<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaMatriculadoEntity;
use App\Models\EducacaoInclusivaMatriculadoModel;

/**
 * @property int|null $id_matriculado
 * @property-read EducacaoInclusivaMatriculadoEntity|array|null $matriculado
 */
trait EducacaoInclusivaMatriculadoTrait
{
    public function getMatriculado(): EducacaoInclusivaMatriculadoEntity|array|null
    {
        return $this->id_matriculado ? (new EducacaoInclusivaMatriculadoModel)->find($this->id_matriculado) : null;
    }
}
