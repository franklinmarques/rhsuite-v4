<?php

namespace App\Entities\Relations;

use App\Entities\DimensionamentoEquipeEntity;
use App\Models\DimensionamentoEquipeModel;

/**
 * @property int|null $id_equipe
 * @property-read DimensionamentoEquipeEntity|array|null $equipe
 */
trait DimensionamentoEquipeTrait
{
    public function getEquipe(): DimensionamentoEquipeEntity|array|null
    {
        return $this->id_equipe ? (new DimensionamentoEquipeModel)->find($this->id_equipe) : null;
    }
}
