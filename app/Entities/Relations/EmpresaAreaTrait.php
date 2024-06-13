<?php

namespace App\Entities\Relations;

use App\Entities\EmpresaAreaEntity;
use App\Models\EmpresaAreaModel;

/**
 * @property int|null $id_area
 * @property-read EmpresaAreaEntity|array|null $area
 */
trait EmpresaAreaTrait
{
    public function getArea(): EmpresaAreaEntity|array|null
    {
        return $this->id_area ? (new EmpresaAreaModel)->find($this->id_area) : null;
    }
}
