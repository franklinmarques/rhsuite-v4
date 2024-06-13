<?php

namespace App\Entities\Relations;

use App\Entities\AvaliacaoExpAvaliadorEntity;
use App\Models\AvaliacaoExpAvaliadorModel;

/**
 * @property int|null $id_avaliador
 * @property-read AvaliacaoExpAvaliadorEntity|array|null $avaliacao_exp_avaliador
 */
trait AvaliacaoExpAvaliadorTrait
{
    public function getAvaliacaoExpAvaliador(): AvaliacaoExpAvaliadorEntity|array|null
    {
        return $this->id_avaliador ? (new AvaliacaoExpAvaliadorModel)->find($this->id_avaliador) : null;
    }
}
