<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_instituicao
 * @property-read UsuarioEntity|array|null $usuario_instituicao
 */
trait UsuarioInstituicaoTrait
{
    public function getUsuarioInstituicao(): UsuarioEntity|array|null
    {
        return $this->id_instituicao ? (new UsuarioModel)->find($this->id_instituicao) : null;
    }
}
