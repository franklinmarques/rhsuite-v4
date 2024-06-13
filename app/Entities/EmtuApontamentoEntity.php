<?php

namespace App\Entities;

use App\Models\EmtuAlocadoModel;
use App\Models\EmtuApontamentoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property Time $data
 * @property Time|null $horario_entrada
 * @property Time|null $horario_intervalo
 * @property Time|null $horario_retorno
 * @property Time|null $horario_saida
 * @property int|null $qtde_dias
 * @property Time|null $hora_atraso
 * @property Time|null $hora_extra
 * @property Time|null $desconto_folha
 * @property Time|null $saldo_banco_horas
 * @property Time|null $hora_glosa
 * @property null|string $observacoes
 * @property string $status
 * @property int|null $id_alocado_bck
 * @property int|null $id_backup
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EmtuAlocadoEntity|array|null $alocado
 * @property-read self|array|null $apontamento_backup
 */
class EmtuApontamentoEntity extends Entity
{
    protected $datamap = ['id_backup' => 'id_alocado_bck'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'datetime',
        'horario_entrada' => '?datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => '?datetime',
        'qtde_dias' => '?int',
        'hora_atraso' => '?datetime',
        'hora_extra' => '?datetime',
        'desconto_folha' => '?datetime',
        'saldo_banco_horas' => '?datetime',
        'hora_glosa' => '?datetime',
        'observacoes' => '?string',
        'status' => 'string',
        'id_alocado_bck' => '?int',
    ];

    public function getAlocado(): EmtuAlocadoEntity|array|null
    {
        return $this->id_alocado ? (new EmtuAlocadoModel)->find($this->id_alocado) : null;
    }

    /**
     * @return array|self|null
     * @todo Renomear campo para "id_backup"
     */
    public function getApontamentoBackup(): self|array|null
    {
        return $this->id_alocado_bck ? (new EmtuApontamentoModel)->find($this->id_alocado_bck) : null;
    }
}
