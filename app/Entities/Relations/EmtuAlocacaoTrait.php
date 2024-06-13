<?php

namespace App\Entities\Relations;

use App\Entities\EmtuAlocacaoEntity;
use App\Models\EmtuAlocacaoModel;

/**
 * @property int|null $id_alocacao
 * @property-read EmtuAlocacaoEntity|array|null $alocacao
 */
trait EmtuAlocacaoTrait
{
    public function getAlocacao(): EmtuAlocacaoEntity|array|null
    {
        return $this->id_alocacao ? (new EmtuAlocacaoModel)->find($this->id_alocacao) : null;
    }
}
