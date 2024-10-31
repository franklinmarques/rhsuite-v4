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
    public function getEmpresa(): UsuarioEntity|null
    {
        return $this->attributes['id_empresa'] ? (new UsuarioModel)->find($this->attributes['id_empresa']) : null;
    }
}
