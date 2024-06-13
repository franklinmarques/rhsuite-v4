<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_requisitante
 * @property-read UsuarioEntity|array|null $usuario_requisitante
 */
trait UsuarioRequisitanteTrait
{
    public function getUsuarioRequisitante(): UsuarioEntity|array|null
    {
        return $this->id_requisitante ? (new UsuarioModel)->find($this->id_requisitante) : null;
    }
}
