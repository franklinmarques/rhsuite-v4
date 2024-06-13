<?php

namespace App\Entities\Relations;

use App\Entities\CuidadorAlocacaoEntity;
use App\Models\CuidadorAlocacaoModel;

/**
 * @property int|null $id_alocacao
 * @property-read CuidadorAlocacaoEntity|array|null $alocacao
 */
trait CuidadorAlocacaoTrait
{
    public function getAlocacao(): CuidadorAlocacaoEntity|array|null
    {
        return $this->id_alocacao ? (new CuidadorAlocacaoModel)->find($this->id_alocacao) : null;
    }
}
