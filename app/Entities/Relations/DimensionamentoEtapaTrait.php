<?php

namespace App\Entities\Relations;

use App\Entities\DimensionamentoEtapaEntity;
use App\Models\DimensionamentoEtapaModel;

/**
 * @property int|null $id_etapa
 * @property-read DimensionamentoEtapaEntity|array|null $etapa
 */
trait DimensionamentoEtapaTrait
{
    public function getEtapa(): DimensionamentoEtapaEntity|array|null
    {
        return $this->id_etapa ? (new DimensionamentoEtapaModel)->find($this->id_etapa) : null;
    }
}
