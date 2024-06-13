<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_usuario
 * @property-read UsuarioEntity|array|null $usuario
 */
trait UsuarioTrait
{
    public function getUsuario(): UsuarioEntity|array|null
    {
        return $this->id_usuario ? (new UsuarioModel)->find($this->id_usuario) : null;
    }
}
