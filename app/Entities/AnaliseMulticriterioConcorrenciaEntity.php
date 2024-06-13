<?php

namespace App\Entities;

use App\Models\AnaliseMulticriterioConcorrenteModel;
use App\Models\AnaliseMulticriterioCriterioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_criterio
 * @property int $id_concorrente
 * @property int $desempenho
 * @property float $resultado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseMulticriterioCriterioEntity|array|null $analise_multicriterio_criterio
 * @property-read AnaliseMulticriterioConcorrenteEntity|array|null $analise_multicriterio_concorrente
 */
class AnaliseMulticriterioConcorrenciaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_criterio' => 'int',
        'id_concorrente' => 'int',
        'desempenho' => 'int',
        'resultado' => 'float',
    ];

    public function getAnaliseMulticriterioCriterio(): AnaliseMulticriterioCriterioEntity|array|null
    {
        return $this->id_criterio ? (new AnaliseMulticriterioCriterioModel)->find($this->id_criterio) : null;
    }

    public function getAnaliseMulticriterioConcorrente(): AnaliseMulticriterioConcorrenteEntity|array|null
    {
        return $this->id_concorrente ? (new AnaliseMulticriterioConcorrenteModel)->find($this->id_concorrente) : null;
    }
}
