<?php

namespace App\Entities\Relations;

use App\Entities\PesquisaEntity;
use App\Models\PesquisaModel;

/**
 * @property int|null $id_pesquisa
 * @property-read PesquisaEntity|array|null $pesquisa
 */
trait PesquisaTrait
{
    public function getPesquisa(): PesquisaEntity|array|null
    {
        return $this->id_pesquisa ? (new PesquisaModel)->find($this->id_pesquisa) : null;
    }
}
