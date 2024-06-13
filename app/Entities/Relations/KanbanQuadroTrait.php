<?php

namespace App\Entities\Relations;

use App\Entities\KanbanQuadroEntity;
use App\Models\KanbanQuadroModel;

/**
 * @property int|null $id_quadro
 * @property-read KanbanQuadroEntity|array|null $quadro
 */
trait KanbanQuadroTrait
{
    public function getQuadro(): KanbanQuadroEntity|array|null
    {
        return $this->id_quadro ? (new KanbanQuadroModel)->find($this->id_quadro) : null;
    }
}
