<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaEscolaEntity;
use App\Models\EducacaoInclusivaEscolaModel;

/**
 * @property int|null $id_escola
 * @property-read EducacaoInclusivaEscolaEntity|array|null $escola
 */
trait EducacaoInclusivaEscolaTrait
{
    public function getEscola(): EducacaoInclusivaEscolaEntity|array|null
    {
        return $this->id_escola ? (new EducacaoInclusivaEscolaModel)->find($this->id_escola) : null;
    }
}
