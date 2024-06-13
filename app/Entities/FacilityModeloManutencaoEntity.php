<?php

namespace App\Entities;

use App\Entities\Relations\FacilityModeloTrait;
use App\Models\FacilityManutencaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property int $id_manutencao
 * @property int|null $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityManutencaoEntity|array|null $manutencao
 */
class FacilityModeloManutencaoEntity extends Entity
{
    use FacilityModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_manutencao' => 'int',
        'status' => '?int-bool',
    ];

    public function getManutencao(): FacilityManutencaoEntity|array|null
    {
        return $this->id_manutencao ? (new FacilityManutencaoModel)->find($this->id_manutencao) : null;
    }
}
