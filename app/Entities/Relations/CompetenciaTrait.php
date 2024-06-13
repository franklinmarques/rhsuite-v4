<?php

namespace App\Entities\Relations;

use App\Entities\CompetenciaEntity;
use App\Models\CompetenciaModel;

/**
 * @property int $id_competencia
 * @property-read CompetenciaEntity|array|null $competencia
 */
trait CompetenciaTrait
{
    public function getCompetencia(): CompetenciaEntity|array|null
    {
        return $this->id_competencia ? (new CompetenciaModel)->find($this->id_competencia) : null;
    }
}
