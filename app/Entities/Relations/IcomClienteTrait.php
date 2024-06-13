<?php

namespace App\Entities\Relations;

use App\Entities\IcomClienteEntity;
use App\Models\IcomClienteModel;

/**
 * @property int|null $id_cliente
 * @property-read IcomClienteEntity|array|null $cliente
 */
trait IcomClienteTrait
{
    public function getCliente(): IcomClienteEntity|array|null
    {
        return $this->id_cliente ? (new IcomClienteModel)->find($this->id_cliente) : null;
    }
}
