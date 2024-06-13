<?php

namespace App\Entities\Relations;

use App\Entities\RecrutamentoUsuarioEntity;
use App\Models\RecrutamentoUsuarioModel;

/**
 * @property int|null $id_usuario
 * @property-read RecrutamentoUsuarioEntity|array|null $usuario
 */
trait RecrutamentoUsuarioTrait
{
    public function getUsuario(): RecrutamentoUsuarioEntity|array|null
    {
        return $this->id_usuario ? (new RecrutamentoUsuarioModel)->find($this->id_usuario) : null;
    }
}
