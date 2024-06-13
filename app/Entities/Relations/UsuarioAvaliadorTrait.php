<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_avaliador
 * @property-read UsuarioEntity|array|null $usuario_avaliador
 */
trait UsuarioAvaliadorTrait
{
    public function getUsuarioAvaliador(): UsuarioEntity|array|null
    {
        return $this->id_avaliador ? (new UsuarioModel)->find($this->id_avaliador) : null;
    }
}
