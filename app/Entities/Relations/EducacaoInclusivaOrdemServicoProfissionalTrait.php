<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaOrdemServicoProfissionalEntity;
use App\Models\EducacaoInclusivaOrdemServicoProfissionalModel;

/**
 * @property int|null $id_os_profissional
 * @property-read EducacaoInclusivaOrdemServicoProfissionalEntity|array|null $ordem_servico_profissional
 */
trait EducacaoInclusivaOrdemServicoProfissionalTrait
{
    public function getOrdemServicoProfissional(): EducacaoInclusivaOrdemServicoProfissionalEntity|array|null
    {
        return $this->id_os_profissional ? (new EducacaoInclusivaOrdemServicoProfissionalModel)->find($this->id_os_profissional) : null;
    }
}
