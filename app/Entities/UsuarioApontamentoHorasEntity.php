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
 * @property Time $data_hora
 * @property string $turno_evento
 * @property float|null $latitude
 * @property float|null $longitude
 * @property Time|null $saldo_horas
 * @property Time|null $banco_horas
 * @property Time|null $descontos_folha
 * @property null|string $modo_cadastramento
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
class UsuarioApontamentoHorasEntity extends Entity
{
    use EmpresaAreaTrait, EmpresaDepartamentoTrait, EmpresaSetorTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_hora' => 'datetime',
        'turno_evento' => 'string',
        'latitude' => '?float',
        'longitude' => '?float',
        'saldo_horas' => '?datetime',
        'banco_horas' => '?datetime',
        'descontos_folha' => '?datetime',
        'modo_cadastramento' => '?string',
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
