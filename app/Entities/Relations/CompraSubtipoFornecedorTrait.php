<?php

namespace App\Entities\Relations;

use App\Entities\CompraSubtipoFornecedorEntity;
use App\Models\CompraSubtipoFornecedorModel;

/**
 * @property int|null $id_subtipo
 * @property-read CompraSubtipoFornecedorEntity|array|null $subtipo
 */
trait CompraSubtipoFornecedorTrait
{
    public function getSubtipo(): CompraSubtipoFornecedorEntity|array|null
    {
        return $this->id_subtipo ? (new CompraSubtipoFornecedorModel)->find($this->id_subtipo) : null;
    }
}
