<?php

namespace App\Entities;

use App\Entities\Relations\AnaliseSwotTrait;
use App\Models\AnaliseSwotAmbienteExternoModel;
use App\Models\AnaliseSwotAmbienteInternoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_ambiente_externo
 * @property int $id_ambiente_interno
 * @property string $avaliacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseSwotAmbienteExternoEntity|array|null $analise_swot_ambiente_externo
 * @property-read AnaliseSwotAmbienteInternoEntity|array|null $analise_swot_ambiente_interno
 */
class AnaliseSwotConsolidacaoEntity extends Entity
{
    use AnaliseSwotTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_analise' => 'int',
        'id_ambiente_externo' => 'int',
        'id_ambiente_interno' => 'int',
        'avaliacao' => 'string',
    ];

    public function getAnaliseSwotAmbienteExterno(): AnaliseSwotAmbienteExternoEntity|array|null
    {
        return $this->id_ambiente_externo ? (new AnaliseSwotAmbienteExternoModel)->find($this->id_ambiente_externo) : null;
    }

    public function getAnaliseSwotAmbienteInterno(): AnaliseSwotAmbienteInternoEntity|array|null
    {
        return $this->id_ambiente_interno ? (new AnaliseSwotAmbienteInternoModel)->find($this->id_ambiente_interno) : null;
    }
}
