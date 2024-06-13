<?php

namespace App\Entities;

use App\Models\DimensionamentoPlanoTrabalhoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_plano_trabalho
 * @property string $nome
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property Time|null $horario_inicio
 * @property Time|null $horario_termino
 * @property int $plano_diario
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read DimensionamentoPlanoTrabalhoEntity|array|null $plano_trabalho
 */
class DimensionamentoJobEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_plano_trabalho' => 'int',
        'nome' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'horario_inicio' => '?datetime',
        'horario_termino' => '?datetime',
        'plano_diario' => 'int-bool',
        'status' => 'string',
    ];

    public function getPlanoTrabalho(): DimensionamentoPlanoTrabalhoEntity|array|null
    {
        return $this->id_plano_trabalho ? (new DimensionamentoPlanoTrabalhoModel)->find($this->id_plano_trabalho) : null;
    }
}
