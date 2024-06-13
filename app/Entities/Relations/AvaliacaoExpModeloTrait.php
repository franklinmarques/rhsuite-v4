<?php

namespace App\Entities\Relations;

use App\Entities\AvaliacaoExpModeloEntity;
use App\Models\AvaliacaoExpModeloModel;

/**
 * @property int|null $id_modelo
 * @property-read AvaliacaoExpModeloEntity|array|null $avaliacao_exp_modelo
 */
trait AvaliacaoExpModeloTrait
{
    public function getAvaliacaoExpModelo(): AvaliacaoExpModeloEntity|array|null
    {
        return $this->id_modelo ? (new AvaliacaoExpModeloModel)->find($this->id_modelo) : null;
    }
}
