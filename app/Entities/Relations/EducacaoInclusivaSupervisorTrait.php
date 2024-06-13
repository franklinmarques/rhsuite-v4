<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaSupervisorEntity;
use App\Models\EducacaoInclusivaSupervisorModel;

/**
 * @property int|null $id_supervisor
 * @property-read EducacaoInclusivaSupervisorEntity|array|null $supervisor
 */
trait EducacaoInclusivaSupervisorTrait
{
    public function getSupervisor(): EducacaoInclusivaSupervisorEntity|array|null
    {
        return $this->id_supervisor ? (new EducacaoInclusivaSupervisorModel)->find($this->id_supervisor) : null;
    }
}
