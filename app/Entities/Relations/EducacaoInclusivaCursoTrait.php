<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaCursoEntity;
use App\Models\EducacaoInclusivaCursoModel;

/**
 * @property int|null $id_curso
 * @property-read EducacaoInclusivaCursoEntity|array|null $curso
 */
trait EducacaoInclusivaCursoTrait
{
    public function getCurso(): EducacaoInclusivaCursoEntity|array|null
    {
        return $this->id_curso ? (new EducacaoInclusivaCursoModel)->find($this->id_curso) : null;
    }
}
