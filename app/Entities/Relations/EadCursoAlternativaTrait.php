<?php

namespace App\Entities\Relations;

use App\Entities\EadCursoAlternativaEntity;
use App\Models\EadCursoAlternativaModel;

/**
 * @property int|null $id_alternativa
 * @property-read EadCursoAlternativaEntity|array|null $alternativa
 */
trait EadCursoAlternativaTrait
{
    public function getCursoAlternativa(): EadCursoAlternativaEntity|array|null
    {
        return $this->id_alternativa ? (new EadCursoAlternativaModel)->find($this->id_alternativa) : null;
    }
}
