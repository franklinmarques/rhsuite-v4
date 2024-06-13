<?php

namespace App\Entities\Relations;

use App\Entities\RequisicaoDePessoalEntity;
use App\Models\RequisicaoDePessoalModel;

/**
 * @property int|null $id_requisicao
 * @property-read RequisicaoDePessoalEntity|array|null $requisicao
 */
trait RequisicaoDePessoalTrait
{
    public function getRequisicao(): RequisicaoDePessoalEntity|array|null
    {
        return $this->id_requisicao ? (new RequisicaoDePessoalModel)->find($this->id_requisicao) : null;
    }
}
