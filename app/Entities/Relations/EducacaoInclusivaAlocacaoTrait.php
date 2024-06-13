<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaAlocacaoEntity;
use App\Models\EducacaoInclusivaAlocacaoModel;

/**
 * @property int|null $id_alocacao
 * @property-read EducacaoInclusivaAlocacaoEntity|array|null $alocacao
 */
trait EducacaoInclusivaAlocacaoTrait
{
    public function getAlocacao(): EducacaoInclusivaAlocacaoEntity|array|null
    {
        return $this->id_alocacao ? (new EducacaoInclusivaAlocacaoModel)->find($this->id_alocacao) : null;
    }
}
