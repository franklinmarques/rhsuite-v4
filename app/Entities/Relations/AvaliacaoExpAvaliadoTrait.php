<?php

namespace App\Entities\Relations;

use App\Entities\AvaliacaoExpAvaliadoEntity;
use App\Models\AvaliacaoExpAvaliadoModel;

/**
 * @property int|null $id_avaliado
 * @property-read AvaliacaoExpAvaliadoEntity|array|null $avaliacao_exp_avaliado
 */
trait AvaliacaoExpAvaliadoTrait
{
    public function getAvaliacaoExpAvaliado(): AvaliacaoExpAvaliadoEntity|array|null
    {
        return $this->id_avaliado ? (new AvaliacaoExpAvaliadoModel)->find($this->id_avaliado) : null;
    }
}
