<?php

namespace App\Entities\Relations;

use App\Entities\AvaliacaoExpPerguntaEntity;
use App\Models\AvaliacaoExpPerguntaModel;

/**
 * @property int|null $id_pergunta
 * @property-read AvaliacaoExpPerguntaEntity|array|null $avaliacao_exp_pergunta
 */
trait AvaliacaoExpPerguntaTrait
{
    public function getAvaliacaoExpPergunta(): AvaliacaoExpPerguntaEntity|array|null
    {
        return $this->id_pergunta ? (new AvaliacaoExpPerguntaModel)->find($this->id_pergunta) : null;
    }
}
