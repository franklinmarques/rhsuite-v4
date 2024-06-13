<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaSupervisaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_supervisao
 * @property null|string $saldo_mes1
 * @property null|string $saldo_mes2
 * @property null|string $saldo_mes3
 * @property null|string $saldo_mes4
 * @property null|string $saldo_mes5
 * @property null|string $saldo_mes6
 * @property null|string $saldo_mes7
 * @property null|string $saldo_acumulado_mes1
 * @property null|string $saldo_acumulado_mes2
 * @property null|string $saldo_acumulado_mes3
 * @property null|string $saldo_acumulado_mes4
 * @property null|string $saldo_acumulado_mes5
 * @property null|string $saldo_acumulado_mes6
 * @property null|string $saldo_acumulado_mes7
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaSaldoBancoHorasEntity extends Entity
{
    use EducacaoInclusivaSupervisaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_supervisao' => 'int',
        'saldo_mes1' => '?string',
        'saldo_mes2' => '?string',
        'saldo_mes3' => '?string',
        'saldo_mes4' => '?string',
        'saldo_mes5' => '?string',
        'saldo_mes6' => '?string',
        'saldo_mes7' => '?string',
        'saldo_acumulado_mes1' => '?string',
        'saldo_acumulado_mes2' => '?string',
        'saldo_acumulado_mes3' => '?string',
        'saldo_acumulado_mes4' => '?string',
        'saldo_acumulado_mes5' => '?string',
        'saldo_acumulado_mes6' => '?string',
        'saldo_acumulado_mes7' => '?string',
    ];
}
