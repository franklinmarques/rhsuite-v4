<?php

namespace App\Entities\Relations;

use App\Entities\AnaliseSwotEntity;
use App\Models\AnaliseSwotModel;

/**
 * @property int $id_analise
 * @property-read AnaliseSwotEntity|array|null $analise_swot
 */
trait AnaliseSwotTrait
{
    public function getAnaliseSwot(): AnaliseSwotEntity|array|null
    {
        return $this->id_analise ? (new AnaliseSwotModel)->find($this->id_analise) : null;
    }
}
