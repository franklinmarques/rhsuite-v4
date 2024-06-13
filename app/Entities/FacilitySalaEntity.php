<?php

namespace App\Entities;

use App\Models\FacilityAndarModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_andar
 * @property string $sala
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityAndarEntity|array|null $andar
 */
class FacilitySalaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_andar' => 'int',
        'sala' => 'string',
    ];

    public function getAndar(): FacilityAndarEntity|array|null
    {
        return $this->id_andar ? (new FacilityAndarModel)->find($this->id_andar) : null;
    }
}
