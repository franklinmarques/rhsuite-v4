<?php

namespace App\Entities\Relations;

use App\Entities\EmpresaSetorEntity;
use App\Models\EmpresaSetorModel;

/**
 * @property int|null $id_setor
 * @property-read EmpresaSetorEntity|array|null $setor
 */
trait EmpresaSetorTrait
{
    public function getSetor(): EmpresaSetorEntity|array|null
    {
        return $this->id_setor ? (new EmpresaSetorModel)->find($this->id_setor) : null;
    }
}
