<?php

namespace App\Entities\Relations;

use App\Entities\EadCursoPaginaEntity;
use App\Models\EadCursoPaginaModel;

/**
 * @property int|null $id_pagina
 * @property-read EadCursoPaginaEntity|array|null $pagina
 */
trait EadCursoPaginaTrait
{
    public function getCursoPagina(): EadCursoPaginaEntity|array|null
    {
        return $this->id_pagina ? (new EadCursoPaginaModel)->find($this->id_pagina) : null;
    }
}
