<?php

namespace App\Entities\Relations;

use App\Entities\CargoEntity;
use App\Models\CargoModel;

/**
 * @property int|null $id_cargo
 * @property-read CargoEntity|array|null $cargo
 */
trait CargoTrait
{
    public function getCargo(): CargoEntity|array|null
    {
        return $this->id_cargo ? (new CargoModel)->find($this->id_cargo) : null;
    }
}
