<?php

namespace App\Entities;

use App\Entities\Relations\DimensionamentoExecutorTrait;
use App\Models\DimensionamentoJobModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_job
 * @property int $id_executor
 * @property float|null $volume_trabalho
 * @property float|null $qtde_horas_disponiveis
 * @property null|string $tipo_valor
 * @property null|string $tipo_mao_obra
 * @property null|string $unidades
 * @property null|string $mao_obra
 * @property float|null $carga_horaria_necessaria
 * @property Time|null $horario_inicio_projetado
 * @property Time|null $horario_termino_projetado
 * @property Time|null $horario_inicio_real
 * @property Time|null $horario_termino_real
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read DimensionamentoJobEntity|array|null $job
 */
class DimensionamentoProgramaEntity extends Entity
{
    use DimensionamentoExecutorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_job' => 'int',
        'id_executor' => 'int',
        'volume_trabalho' => '?float',
        'qtde_horas_disponiveis' => '?float',
        'tipo_valor' => '?string',
        'tipo_mao_obra' => '?string',
        'unidades' => '?string',
        'mao_obra' => '?string',
        'carga_horaria_necessaria' => '?float',
        'horario_inicio_projetado' => '?datetime',
        'horario_termino_projetado' => '?datetime',
        'horario_inicio_real' => '?datetime',
        'horario_termino_real' => '?datetime',
        'status' => 'string',
    ];

    public function getJob(): DimensionamentoJobEntity|array|null
    {
        return $this->id_job ? (new DimensionamentoJobModel)->find($this->id_job) : null;
    }
}
