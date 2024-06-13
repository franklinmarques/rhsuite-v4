<?php

namespace App\Entities\Relations;

use App\Entities\EadCursoEntity;
use App\Models\EadCursoModel;

/**
 * @property int|null $id_curso
 * @property-read EadCursoEntity|array|null $curso
 */
trait EadCursoTrait
{
    public function getCurso(): EadCursoEntity|array|null
    {
        return $this->id_curso ? (new EadCursoModel)->find($this->id_curso) : null;
    }
}
