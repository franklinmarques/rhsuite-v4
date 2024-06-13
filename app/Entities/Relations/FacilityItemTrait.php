<?php

namespace App\Entities\Relations;

use App\Entities\FacilityItemEntity;
use App\Models\FacilityItemModel;

/**
 * @property int|null $id_item
 * @property-read FacilityItemEntity|array|null $item
 */
trait FacilityItemTrait
{
    public function getItem(): FacilityItemEntity|array|null
    {
        return $this->id_item ? (new FacilityItemModel)->find($this->id_item) : null;
    }
}
