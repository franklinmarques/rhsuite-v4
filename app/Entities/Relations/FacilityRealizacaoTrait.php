<?php

namespace App\Entities\Relations;

use App\Entities\FacilityRealizacaoEntity;
use App\Models\FacilityRealizacaoModel;

/**
 * @property int|null $id_realizacao
 * @property-read FacilityRealizacaoEntity|array|null $realizacao
 */
trait FacilityRealizacaoTrait
{
    public function getRealizacao(): FacilityRealizacaoEntity|array|null
    {
        return $this->id_realizacao ? (new FacilityRealizacaoModel)->find($this->id_realizacao) : null;
    }
}
