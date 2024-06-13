<?php

namespace App\Entities\Relations;

use App\Entities\EducacaoInclusivaDiretoriaEntity;
use App\Models\EducacaoInclusivaDiretoriaModel;

/**
 * @property int|null $id_diretoria
 * @property-read EducacaoInclusivaDiretoriaEntity|array|null $diretoria
 */
trait EducacaoInclusivaDiretoriaTrait
{
    public function getDiretoria(): EducacaoInclusivaDiretoriaEntity|array|null
    {
        return $this->id_diretoria ? (new EducacaoInclusivaDiretoriaModel)->find($this->id_diretoria) : null;
    }
}
