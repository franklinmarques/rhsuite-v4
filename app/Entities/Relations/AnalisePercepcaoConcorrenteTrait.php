<?php

namespace App\Entities\Relations;

use App\Entities\AnalisePercepcaoConcorrenteEntity;
use App\Models\AnalisePercepcaoConcorrenteModel;

/**
 * @property int $id_concorrente
 * @property-read AnalisePercepcaoConcorrenteEntity|array|null $analise_percepcao_concorrente
 */
trait AnalisePercepcaoConcorrenteTrait
{
    public function getAnalisePercepcaoConcorrente(): AnalisePercepcaoConcorrenteEntity|array|null
    {
        return $this->id_concorrente ? (new AnalisePercepcaoConcorrenteModel)->find($this->id_concorrente) : null;
    }
}
