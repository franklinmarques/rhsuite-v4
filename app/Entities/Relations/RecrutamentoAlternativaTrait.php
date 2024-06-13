<?php

namespace App\Entities\Relations;

use App\Entities\RecrutamentoAlternativaEntity;
use App\Models\RecrutamentoAlternativaModel;

/**
 * @property int|null $id_alternativa
 * @property-read RecrutamentoAlternativaEntity|array|null $alternativa
 */
trait RecrutamentoAlternativaTrait
{
    public function getAlternativa(): RecrutamentoAlternativaEntity|array|null
    {
        return $this->id_alternativa ? (new RecrutamentoAlternativaModel)->find($this->id_alternativa) : null;
    }
}
