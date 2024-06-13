<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int|null $id_old
 * @property Time $data_hora
 * @property string $turno_evento
 * @property int|null $numero_turno
 * @property Time $data_hora_entrada
 * @property string $tipo_evento_entrada
 * @property Time|null $data_hora_saida
 * @property null|string $tipo_evento_saida
 * @property float|null $latitude
 * @property float|null $longitude
 * @property Time|null $saldo_horas
 * @property Time|null $saldo_horas_2
 * @property Time|null $banco_horas
 * @property Time|null $descontos_folha
 * @property int|null $modo_automatico
 * @property int|null $entrada_automatica
 * @property int|null $saida_automatica
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property null|string $justificativa
 * @property null|string $aceite_justificativa
 * @property Time|null $data_aceite
 * @property null|string $observacoes_aceite
 * @property int|null $id_usuario_aceite
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioApontamentoHoras2Entity extends Entity
{
    use EmpresaAreaTrait, EmpresaDepartamentoTrait, EmpresaSetorTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_old' => '?int',
        'data_hora' => 'datetime',
        'turno_evento' => 'string',
        'numero_turno' => '?int',
        'data_hora_entrada' => 'datetime',
        'tipo_evento_entrada' => 'string',
        'data_hora_saida' => '?datetime',
        'tipo_evento_saida' => '?string',
        'latitude' => '?float',
        'longitude' => '?float',
        'saldo_horas' => '?datetime',
        'saldo_horas_2' => '?datetime',
        'banco_horas' => '?datetime',
        'descontos_folha' => '?datetime',
        'modo_automatico' => '?int-bool',
        'entrada_automatica' => '?int-bool',
        'saida_automatica' => '?int-bool',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'justificativa' => '?string',
        'aceite_justificativa' => '?string',
        'data_aceite' => '?datetime',
        'observacoes_aceite' => '?string',
        'id_usuario_aceite' => '?int',
    ];
}
