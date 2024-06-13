<?php

namespace App\Entities\Relations;

use App\Entities\CuidadorEscolaEntity;
use App\Models\CuidadorEscolaModel;

/**
 * @property int|null $id_escola
 * @property-read CuidadorEscolaEntity|array|null $escola
 */
trait CuidadorEscolaTrait
{
    public function getEscola(): CuidadorEscolaEntity|array|null
    {
        return $this->id_escola ? (new CuidadorEscolaModel)->find($this->id_escola) : null;
    }
}
