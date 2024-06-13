<?php

namespace App\Entities\Relations;

use App\Entities\IcomAlocacaoEntity;
use App\Models\IcomAlocacaoModel;

/**
 * @property int|null $id_alocacao
 * @property-read IcomAlocacaoEntity|array|null $alocacao
 */
trait IcomAlocacaoTrait
{
    public function getAlocacao(): IcomAlocacaoEntity|array|null
    {
        return $this->id_alocacao ? (new IcomAlocacaoModel)->find($this->id_alocacao) : null;
    }
}
