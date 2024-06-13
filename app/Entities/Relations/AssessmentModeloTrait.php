<?php

namespace App\Entities\Relations;

use App\Entities\AssessmentModeloEntity;
use App\Models\AssessmentModeloModel;

/**
 * @property int $id_modelo
 * @property-read AssessmentModeloEntity|array|null $assessment_modelo
 */
trait AssessmentModeloTrait
{
    public function getAnaliseSwot(): AssessmentModeloEntity|array|null
    {
        return $this->id_modelo ? (new AssessmentModeloModel)->find($this->id_modelo) : null;
    }
}
