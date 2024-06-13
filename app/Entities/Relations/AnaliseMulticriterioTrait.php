<?php

namespace App\Entities\Relations;

use App\Entities\AnaliseMulticriterioEntity;
use App\Models\AnaliseMulticriterioModel;

/**
 * @property int $id_analise
 * @property-read AnaliseMulticriterioEntity|array|null $analise_multicriterio
 */
trait AnaliseMulticriterioTrait
{
    public function getAnaliseMulticriterio(): AnaliseMulticriterioEntity|array|null
    {
        return $this->id_analise ? (new AnaliseMulticriterioModel)->find($this->id_analise) : null;
    }
}
