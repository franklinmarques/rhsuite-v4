<?php

namespace App\Entities\Relations;

use App\Entities\DimensionamentoExecutorEntity;
use App\Models\DimensionamentoExecutorModel;

/**
 * @property int|null $id_executor
 * @property-read DimensionamentoExecutorEntity|array|null $executor
 */
trait DimensionamentoExecutorTrait
{
    public function getExecutor(): DimensionamentoExecutorEntity|array|null
    {
        return $this->id_executor ? (new DimensionamentoExecutorModel)->find($this->id_executor) : null;
    }
}
