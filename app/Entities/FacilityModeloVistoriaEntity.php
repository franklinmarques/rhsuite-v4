<?php

namespace App\Entities;

use App\Entities\Relations\FacilityModeloTrait;
use App\Models\FacilityVistoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property int $id_vistoria
 * @property int|null $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityVistoriaEntity|array|null $vistoria
 */
class FacilityModeloVistoriaEntity extends Entity
{
    use FacilityModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_vistoria' => 'int',
        'status' => '?int-bool',
    ];

    public function getVistoria(): FacilityVistoriaEntity|array|null
    {
        return $this->id_vistoria ? (new FacilityVistoriaModel)->find($this->id_vistoria) : null;
    }
}
