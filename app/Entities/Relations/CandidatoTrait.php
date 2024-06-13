<?php

namespace App\Entities\Relations;

use App\Entities\CandidatoEntity;
use App\Models\CandidatoModel;

/**
 * @property int|null $id_candidato
 * @property-read CandidatoEntity|array|null $candidato
 */
trait CandidatoTrait
{
    public function getCandidato(): CandidatoEntity|array|null
    {
        return $this->id_candidato ? (new CandidatoModel)->find($this->id_candidato) : null;
    }
}
