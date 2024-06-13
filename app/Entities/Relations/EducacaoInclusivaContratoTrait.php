<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaContratoEntity;
use App\Models\EducacaoInclusivaContratoModel;

/**
 * @property int|null $id_contrato
 * @property-read EducacaoInclusivaContratoEntity|array|null $contrato
 */
trait EducacaoInclusivaContratoTrait
{
    public function getContrato(): EducacaoInclusivaContratoEntity|array|null
    {
        return $this->id_contrato ? (new EducacaoInclusivaContratoModel)->find($this->id_contrato) : null;
    }
}
