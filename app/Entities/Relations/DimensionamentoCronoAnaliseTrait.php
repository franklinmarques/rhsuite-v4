<?php

namespace App\Entities\Relations;

use App\Entities\DimensionamentoCronoAnaliseEntity;
use App\Models\DimensionamentoCronoAnaliseModel;

/**
 * @property int|null $id_crono_analise
 * @property-read DimensionamentoCronoAnaliseEntity|array|null $crono_analise
 */
trait DimensionamentoCronoAnaliseTrait
{
    public function getCronoAnalise(): DimensionamentoCronoAnaliseEntity|array|null
    {
        return $this->id_crono_analise ? (new DimensionamentoCronoAnaliseModel)->find($this->id_crono_analise) : null;
    }
}
