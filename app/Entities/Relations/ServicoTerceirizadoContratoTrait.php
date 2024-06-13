<?php

namespace App\Entities\Relations;

use App\Entities\ServicoTerceirizadoContratoEntity;
use App\Models\ServicoTerceirizadoContratoModel;

/**
 * @property int|null $id_contrato
 * @property-read ServicoTerceirizadoContratoEntity|array|null $contrato
 */
trait ServicoTerceirizadoContratoTrait
{
    public function getContrato(): ServicoTerceirizadoContratoEntity|array|null
    {
        return $this->id_contrato ? (new ServicoTerceirizadoContratoModel)->find($this->id_contrato) : null;
    }
}
