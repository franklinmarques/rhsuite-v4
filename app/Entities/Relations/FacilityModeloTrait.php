<?php

namespace App\Entities\Relations;

use App\Entities\FacilityModeloEntity;
use App\Models\FacilityModeloModel;

/**
 * @property int|null $id_modelo
 * @property-read FacilityModeloEntity|array|null $modelo
 */
trait FacilityModeloTrait
{
    public function getModelo(): FacilityModeloEntity|array|null
    {
        return $this->id_modelo ? (new FacilityModeloModel)->find($this->id_modelo) : null;
    }
}
