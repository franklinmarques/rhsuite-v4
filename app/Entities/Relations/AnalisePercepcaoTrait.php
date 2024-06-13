<?php

namespace App\Entities\Relations;

use App\Entities\AnalisePercepcaoEntity;
use App\Models\AnalisePercepcaoModel;

/**
 * @property int $id_analise
 * @property-read AnalisePercepcaoEntity|array|null $analise_percepcao
 */
trait AnalisePercepcaoTrait
{
    public function getAnalisePercepcao(): AnalisePercepcaoEntity|array|null
    {
        return $this->id_analise ? (new AnalisePercepcaoModel)->find($this->id_analise) : null;
    }
}
