<?php

namespace App\Entities;

use App\Models\CuidadorFrequenciaModel;
use App\Models\CuidadorInsumoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_frequencia
 * @property int $id_insumo
 * @property int $qtde
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CuidadorFrequenciaEntity|array|null $frequencia
 * @property-read CuidadorinsumoEntity|array|null $insumo
 */
class CuidadorConsumoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_frequencia' => 'int',
        'id_insumo' => 'int',
        'qtde' => 'int',
    ];

    public function getFrequencia(): CuidadorFrequenciaEntity|array|null
    {
        return $this->id_frequencia ? (new CuidadorFrequenciaModel)->find($this->id_frequencia) : null;
    }

    public function getInsumo(): CuidadorInsumoEntity|array|null
    {
        return $this->id_insumo ? (new CuidadorInsumoModel)->find($this->id_insumo) : null;
    }
}
