<?php

namespace App\Entities\Relations;

use App\Entities\RecrutamentoPerguntaEntity;
use App\Models\RecrutamentoPerguntaModel;

/**
 * @property int|null $id_pergunta
 * @property-read RecrutamentoPerguntaEntity|array|null $pergunta
 */
trait RecrutamentoPerguntaTrait
{
    public function getPegunta(): RecrutamentoPerguntaEntity|array|null
    {
        return $this->id_pergunta ? (new RecrutamentoPerguntaModel)->find($this->id_pergunta) : null;
    }
}
