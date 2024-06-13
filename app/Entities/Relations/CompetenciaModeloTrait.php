<?php

namespace App\Entities\Relations;

use App\Entities\CompetenciaModeloEntity;
use App\Models\CompetenciaModeloModel;

/**
 * @property int $id_modelo
 * @property-read CompetenciaModeloEntity|array|null $competencia_modelo
 */
trait CompetenciaModeloTrait
{
    public function getCompetenciaModelo(): CompetenciaModeloEntity|array|null
    {
        return $this->id_modelo ? (new CompetenciaModeloModel)->find($this->id_modelo) : null;
    }
}
