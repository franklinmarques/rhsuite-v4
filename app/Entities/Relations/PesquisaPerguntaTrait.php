<?php

namespace App\Entities\Relations;

use App\Entities\PesquisaPerguntaEntity;
use App\Models\PesquisaPerguntaModel;

/**
 * @property int|null $id_pergunta
 * @property-read PesquisaPerguntaEntity|array|null $pergunta
 */
trait PesquisaPerguntaTrait
{
    public function getPegunta(): PesquisaPerguntaEntity|array|null
    {
        return $this->id_pergunta ? (new PesquisaPerguntaModel)->find($this->id_pergunta) : null;
    }
}
