<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_usuario_aprovador
 * @property-read UsuarioEntity|array|null $usuario_aprovador
 */
trait UsuarioAprovadorTrait
{
    public function getUsuarioAprovador(): UsuarioEntity|array|null
    {
        return $this->id_usuario_aprovador ? (new UsuarioModel)->find($this->id_usuario_aprovador) : null;
    }
}
