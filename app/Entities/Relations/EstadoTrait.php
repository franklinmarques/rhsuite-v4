<?php

namespace App\Entities\Relations;

use App\Entities\EstadoEntity;
use App\Models\EstadoModel;

/**
 * @property int|null $id_estado
 * @property-read EstadoEntity|array|null $estado
 */
trait EstadoTrait
{
    public function getEstado(): EstadoEntity|array|null
    {
        return $this->id_estado ? (new EstadoModel)->find($this->id_estado) : null;
    }
}
