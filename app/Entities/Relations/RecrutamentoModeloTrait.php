<?php

namespace App\Entities\Relations;

use App\Entities\RecrutamentoModeloEntity;
use App\Models\RecrutamentoModeloModel;

/**
 * @property int|null $id_modelo
 * @property-read RecrutamentoModeloEntity|array|null $modelo
 */
trait RecrutamentoModeloTrait
{
    public function getModelo(): RecrutamentoModeloEntity|array|null
    {
        return $this->id_modelo ? (new RecrutamentoModeloModel)->find($this->id_modelo) : null;
    }
}
