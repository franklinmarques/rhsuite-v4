<?php

namespace App\Entities\Relations;

use App\Entities\DimensionamentoProcessoEntity;
use App\Models\DimensionamentoProcessoModel;

/**
 * @property int|null $id_processo
 * @property-read DimensionamentoProcessoEntity|array|null $processo
 */
trait DimensionamentoProcessoTrait
{
    public function getProcesso(): DimensionamentoProcessoEntity|array|null
    {
        return $this->id_processo ? (new DimensionamentoProcessoModel)->find($this->id_processo) : null;
    }
}
