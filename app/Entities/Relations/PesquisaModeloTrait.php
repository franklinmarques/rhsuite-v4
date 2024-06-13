<?php

namespace App\Entities\Relations;

use App\Entities\PesquisaModeloEntity;
use App\Models\PesquisaModeloModel;

/**
 * @property int|null $id_modelo
 * @property-read PesquisaModeloEntity|array|null $modelo
 */
trait PesquisaModeloTrait
{
    public function getModelo(): PesquisaModeloEntity|array|null
    {
        return $this->id_modelo ? (new PesquisaModeloModel)->find($this->id_modelo) : null;
    }
}
