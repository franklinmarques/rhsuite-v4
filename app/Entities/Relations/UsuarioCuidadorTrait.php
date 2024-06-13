<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_cuidador
 * @property-read UsuarioEntity|array|null $usuario_cuidador
 */
trait UsuarioCuidadorTrait
{
    public function getUsuarioCuidador(): UsuarioEntity|array|null
    {
        return $this->id_cuidador ? (new UsuarioModel)->find($this->id_cuidador) : null;
    }
}
