<?php

namespace App\Entities\Relations;

use App\Entities\JobDescriptorEntity;
use App\Models\JobDescriptorModel;

/**
 * @property int|null $id_descritor
 * @property-read JobDescriptorEntity|array|null $descritor
 */
trait JobDesriptorTrait
{
    public function getDescritor(): JobDescriptorEntity|array|null
    {
        return $this->id_descritor ? (new JobDescriptorModel)->find($this->id_descritor) : null;
    }
}
