<?php

namespace App\Entities\Relations;

use App\Entities\RequisicaoDePessoalCandidatoEntity;
use App\Models\RequisicaoDePessoalCandidatoModel;

/**
 * @property int|null $id_candidato
 * @property-read RequisicaoDePessoalCandidatoEntity|array|null $candidato
 */
trait RequisicaoDePessoalCandidatoTrait
{
    public function getCandidato(): RequisicaoDePessoalCandidatoEntity|array|null
    {
        return $this->id_candidato ? (new RequisicaoDePessoalCandidatoModel)->find($this->id_candidato) : null;
    }
}
