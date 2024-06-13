<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_supervisor
 * @property-read UsuarioEntity|array|null $usuario_supervisor
 */
trait UsuarioSupervisorTrait
{
    public function getUsuarioSupervisor(): UsuarioEntity|array|null
    {
        return $this->id_supervisor ? (new UsuarioModel)->find($this->id_supervisor) : null;
    }
}
