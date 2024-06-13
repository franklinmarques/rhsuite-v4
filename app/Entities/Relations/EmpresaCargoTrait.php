<?php

namespace App\Entities\Relations;

use App\Entities\EmpresaCargoEntity;
use App\Models\EmpresaCargoModel;

/**
 * @property int|null $id_cargo
 * @property-read EmpresaCargoEntity|array|null $cargo
 */
trait EmpresaCargoTrait
{
    public function getCargo(): EmpresaCargoEntity|array|null
    {
        return $this->id_cargo ? (new EmpresaCargoModel)->find($this->id_cargo) : null;
    }
}
