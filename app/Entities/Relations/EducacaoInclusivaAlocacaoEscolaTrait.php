<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaAlocacaoEscolaEntity;
use App\Models\EducacaoInclusivaAlocacaoEscolaModel;

/**
 * @property int|null $id_alocacao_escola
 * @property-read EducacaoInclusivaAlocacaoEscolaEntity|array|null $alocacao_escola
 */
trait EducacaoInclusivaAlocacaoEscolaTrait
{
    public function getAlocacaoEscola(): EducacaoInclusivaAlocacaoEscolaEntity|array|null
    {
        return $this->id_alocacao_escola ? (new EducacaoInclusivaAlocacaoEscolaModel)->find($this->id_alocacao_escola) : null;
    }
}
