<?php

namespace App\Entities;

use App\Entities\Relations\IcomAlocadoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property int|null $id_old
 * @property string $tipo_entrada
 * @property int|null $entrada_automatica
 * @property Time $data_entrada
 * @property Time|null $hora_entrada
 * @property Time|null $horario_especial_entrada
 * @property Time|null $desconto_folha_entrada
 * @property Time|null $saldo_horas_entrada
 * @property null|string $tipo_saida
 * @property int|null $saida_automatica
 * @property Time|null $data_saida
 * @property Time|null $hora_saida
 * @property Time|null $horario_especial_saida
 * @property Time|null $desconto_folha_saida
 * @property Time|null $saldo_horas_saida
 * @property Time|null $horas_diarias
 * @property Time|null $minutos_folga
 * @property Time|null $acrescimo_folha
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomEventoEntity extends Entity
{
    use IcomAlocadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'id_old' => '?int',
        'tipo_entrada' => 'string',
        'entrada_automatica' => '?int-bool',
        'data_entrada' => 'datetime',
        'hora_entrada' => '?datetime',
        'horario_especial_entrada' => '?datetime',
        'desconto_folha_entrada' => '?datetime',
        'saldo_horas_entrada' => '?datetime',
        'tipo_saida' => '?string',
        'saida_automatica' => '?int-bool',
        'data_saida' => '?datetime',
        'hora_saida' => '?datetime',
        'horario_especial_saida' => '?datetime',
        'desconto_folha_saida' => '?datetime',
        'saldo_horas_saida' => '?datetime',
        'horas_diarias' => '?datetime',
        'minutos_folga' => '?datetime',
        'acrescimo_folha' => '?datetime',
        'observacoes' => '?string',
    ];
}
