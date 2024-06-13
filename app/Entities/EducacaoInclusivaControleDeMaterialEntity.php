<?php

namespace App\Entities;

use App\Models\EducacaoInclusivaFrequenciaModel;
use App\Models\EducacaoInclusivaInsumoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_frequencia
 * @property int $id_insumo
 * @property int $qtde
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaFrequenciaEntity|array|null $frequencia
 * @property-read EducacaoInclusivaInsumoEntity|array|null $insumo
 */
class EducacaoInclusivaControleDeMaterialEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_frequencia' => 'int',
        'id_insumo' => 'int',
        'qtde' => 'int',
    ];

    public function getFrequencia(): EducacaoInclusivaFrequenciaEntity|array|null
    {
        return $this->id_frequencia ? (new EducacaoInclusivaFrequenciaModel)->find($this->id_frequencia) : null;
    }

    public function getInsumo(): EducacaoInclusivaInsumoEntity|array|null
    {
        return $this->id_insumo ? (new EducacaoInclusivaInsumoModel)->find($this->id_insumo) : null;
    }
}
