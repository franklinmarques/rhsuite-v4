<?php

namespace App\Entities\Relations;

use App\Entities\EmpresaDepartamentoEntity;
use App\Models\EmpresaDepartamentoModel;

/**
 * @property int|null $id_depto
 * @property-read EmpresaDepartamentoEntity|array|null $departamento
 */
trait EmpresaDepartamentoTrait
{
    public function getDepartamento(): EmpresaDepartamentoEntity|array|null
    {
        return $this->id_depto ? (new EmpresaDepartamentoModel)->find($this->id_depto) : null;
    }
}
