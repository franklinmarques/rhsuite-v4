<?php

namespace App\Entities\Relations;

use App\Entities\ServicoTerceirizadoAlocacaoEntity;
use App\Models\ServicoTerceirizadoAlocacaoModel;

/**
 * @property int|null $id_alocacao
 * @property-read ServicoTerceirizadoAlocacaoEntity|array|null $alocacao
 */
trait ServicoTerceirizadoAlocacaoTrait
{
    public function getAlocacao(): ServicoTerceirizadoAlocacaoEntity|array|null
    {
        return $this->id_alocacao ? (new ServicoTerceirizadoAlocacaoModel)->find($this->id_alocacao) : null;
    }
}
