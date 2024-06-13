<?php

namespace App\Entities\Relations;

use App\Entities\IcomRecursoApoioTelefoneUtilClienteEntity;
use App\Models\IcomRecursoApoioTelefoneUtilClienteModel;

/**
 * @property int|null $id_cliente
 * @property-read IcomRecursoApoioTelefoneUtilClienteEntity|array|null $cliente
 */
trait IcomRecursoApoioTelefoneUtilClienteTrait
{
    public function getRecursoApoioTelefoneUtilCliente(): IcomRecursoApoioTelefoneUtilClienteEntity|array|null
    {
        return $this->id_cliente ? (new IcomRecursoApoioTelefoneUtilClienteModel)->find($this->id_cliente) : null;
    }
}
