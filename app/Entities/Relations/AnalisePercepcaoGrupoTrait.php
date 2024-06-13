<?php

namespace App\Entities\Relations;

use App\Entities\AnalisePercepcaoGrupoEntity;
use App\Models\AnalisePercepcaoGrupoModel;

/**
 * @property int $id_grupo
 * @property-read AnalisePercepcaoGrupoEntity|array|null $analise_percepcao_grupo
 */
trait AnalisePercepcaoGrupoTrait
{
    public function getAnalisePercepcao_grupo(): AnalisePercepcaoGrupoEntity|array|null
    {
        return $this->id_grupo ? (new AnalisePercepcaoGrupoModel)->find($this->id_grupo) : null;
    }
}
