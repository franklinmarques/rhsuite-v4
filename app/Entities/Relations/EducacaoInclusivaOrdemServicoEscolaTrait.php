<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaOrdemServicoEscolaEntity;
use App\Models\EducacaoInclusivaOrdemServicoEscolaModel;

/**
 * @property int|null $id_os_escola
 * @property-read EducacaoInclusivaOrdemServicoEscolaEntity|array|null $ordem_servico_escola
 */
trait EducacaoInclusivaOrdemServicoEscolaTrait
{
    public function getOrdemServicoEscola(): EducacaoInclusivaOrdemServicoEscolaEntity|array|null
    {
        return $this->id_os_escola ? (new EducacaoInclusivaOrdemServicoEscolaModel)->find($this->id_os_escola) : null;
    }
}
