<?php

namespace App\Entities\Relations;

use App\Entities\UsuarioEntity;
use App\Models\UsuarioModel;

/**
 * @property int|null $id_usuario_aprovador_pagto
 * @property-read UsuarioEntity|array|null $usuario_aprovador_pagamento
 */
trait UsuarioAprovadorPagamentoTrait
{
    public function getUsuarioAprovadorPagamento(): UsuarioEntity|array|null
    {
        return $this->id_usuario_aprovador_pagto ? (new UsuarioModel)->find($this->id_usuario_aprovador_pagto) : null;
    }
}
