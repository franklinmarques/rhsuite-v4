<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaAlocadoEntity;
use App\Models\EducacaoInclusivaAlocadoModel;

/**
 * @property int|null $id_alocado
 * @property-read EducacaoInclusivaAlocadoEntity|array|null $alocado
 */
trait EducacaoInclusivaAlocadoTrait
{
    public function getAlocado(): EducacaoInclusivaAlocadoEntity|array|null
    {
        return $this->id_alocado ? (new EducacaoInclusivaAlocadoModel)->find($this->id_alocado) : null;
    }
}
