<?php

namespace App\Entities\Relations;

use App\Entities\FacilityEmpresaEntity;
use App\Models\FacilityEmpresaModel;

/**
 * @property int|null $id_facility_empresa
 * @property-read FacilityEmpresaEntity|array|null $facility_empresa
 */
trait FacilityEmpresaTrait
{
    public function getFacilityEmpresa(): FacilityEmpresaEntity|array|null
    {
        return $this->id_facility_empresa ? (new FacilityEmpresaModel)->find($this->id_facility_empresa) : null;
    }
}
