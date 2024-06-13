<?php

namespace App\Entities;

use App\Models\FacilityUnidadeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_unidade
 * @property string $andar
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityUnidadeEntity|array|null $unidade
 */
class FacilityAndarEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_unidade' => 'int',
        'andar' => 'string',
    ];

    public function getUnidade(): FacilityUnidadeEntity|array|null
    {
        return $this->id_unidade ? (new FacilityUnidadeModel)->find($this->id_unidade) : null;
    }
}
