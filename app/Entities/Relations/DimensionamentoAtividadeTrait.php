<?php

namespace App\Entities\Relations;

use App\Entities\DimensionamentoAtividadeEntity;
use App\Models\DimensionamentoAtividadeModel;

/**
 * @property int|null $id_atividade
 * @property-read DimensionamentoAtividadeEntity|array|null $atividade
 */
trait DimensionamentoAtividadeTrait
{
    public function getAtividade(): DimensionamentoAtividadeEntity|array|null
    {
        return $this->id_atividade ? (new DimensionamentoAtividadeModel)->find($this->id_atividade) : null;
    }
}
