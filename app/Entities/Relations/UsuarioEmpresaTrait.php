<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_empresa
 * @property-read UsuarioEntity|array|null $empresa
 */
trait UsuarioEmpresaTrait
{
    public function getEmpresa(): UsuarioEntity|array|null
    {
        return $this->id_empresa ? (new UsuarioModel)->find($this->id_empresa) : null;
    }
}
