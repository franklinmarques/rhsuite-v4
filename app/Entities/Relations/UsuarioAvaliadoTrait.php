<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_avaliado
 * @property-read UsuarioEntity|array|null $usuario_avaliado
 */
trait UsuarioAvaliadoTrait
{
    public function getUsuarioAvaliado(): UsuarioEntity|array|null
    {
        return $this->id_avaliado ? (new UsuarioModel)->find($this->id_avaliado) : null;
    }
}
