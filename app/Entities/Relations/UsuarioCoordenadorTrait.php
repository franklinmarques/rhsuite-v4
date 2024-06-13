<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_coordenador
 * @property-read UsuarioEntity|array|null $usuario_coordenador
 */
trait UsuarioCoordenadorTrait
{
    public function getUsuarioCoordenador(): UsuarioEntity|array|null
    {
        return $this->id_coordenador ? (new UsuarioModel)->find($this->id_coordenador) : null;
    }
}
