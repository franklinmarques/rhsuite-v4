<?php

namespace App\Entities\Relations;

use App\Entities\MunicipioEntity;
use App\Models\MunicipioModel;

/**
 * @property int|null $id_cidade
 * @property-read MunicipioEntity|array|null $cidade
 */
trait MunicipioTrait
{
    public function getCidade(): MunicipioEntity|array|null
    {
        return $this->id_cidade ? (new MunicipioModel)->find($this->id_cidade) : null;
    }
}
