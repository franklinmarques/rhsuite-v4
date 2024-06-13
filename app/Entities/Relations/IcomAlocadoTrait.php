<?php

namespace App\Entities\Relations;

use App\Entities\IcomAlocadoEntity;
use App\Models\IcomAlocadoModel;

/**
 * @property int|null $id_alocado
 * @property-read IcomAlocadoEntity|array|null $alocado
 */
trait IcomAlocadoTrait
{
    public function getAlocado(): IcomAlocadoEntity|array|null
    {
        return $this->id_alocado ? (new IcomAlocadoModel)->find($this->id_alocado) : null;
    }
}
