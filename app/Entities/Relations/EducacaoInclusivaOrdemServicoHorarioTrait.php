<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaOrdemServicoHorarioEntity;
use App\Models\EducacaoInclusivaOrdemServicoHorarioModel;

/**
 * @property int|null $id_os_horario
 * @property-read EducacaoInclusivaOrdemServicoHorarioEntity|array|null $ordem_servico_horario
 */
trait EducacaoInclusivaOrdemServicoHorarioTrait
{
    public function getOrdemServicoHorario(): EducacaoInclusivaOrdemServicoHorarioEntity|array|null
    {
        return $this->id_os_horario ? (new EducacaoInclusivaOrdemServicoHorarioModel)->find($this->id_os_horario) : null;
    }
}
