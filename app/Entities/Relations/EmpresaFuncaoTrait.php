<?php

namespace App\Entities\Relations;

use App\Entities\EmpresaFuncaoEntity;
use App\Models\EmpresaFuncaoModel;

/**
 * @property int|null $id_funcao
 * @property-read EmpresaFuncaoEntity|array|null $funcao
 */
trait EmpresaFuncaoTrait
{
    public function getFuncao(): EmpresaFuncaoEntity|array|null
    {
        return $this->id_funcao ? (new EmpresaFuncaoModel)->find($this->id_funcao) : null;
    }
}
