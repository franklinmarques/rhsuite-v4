<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaSupervisorEntity;
use App\Models\EducacaoInclusivaSupervisorModel;

/**
 * @property int|null $id_supervisao
 * @property-read EducacaoInclusivaSupervisorEntity|array|null $supervisao
 */
trait EducacaoInclusivaSupervisaoTrait
{
    public function getSupervisao(): EducacaoInclusivaSupervisorEntity|array|null
    {
        return $this->id_supervisao ? (new EducacaoInclusivaSupervisorModel)->find($this->id_supervisao) : null;
    }
}
