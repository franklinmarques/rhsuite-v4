<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data
 * @property null|string $depto
 * @property null|string $area
 * @property null|string $setor
 * @property null|string $cargo
 * @property null|string $funcao
 * @property null|string $contrato
 * @property int $total_dias_mensais
 * @property int $total_horas_diarias
 * @property null|string $matricula
 * @property null|string $login
 * @property Time|null $horario_entrada
 * @property Time|null $horario_saida
 * @property float $valor_posto
 * @property float $valor_dia
 * @property float $valor_hora
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoPostoEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data' => 'datetime',
        'depto' => '?string',
        'area' => '?string',
        'setor' => '?string',
        'cargo' => '?string',
        'funcao' => '?string',
        'contrato' => '?string',
        'total_dias_mensais' => 'int',
        'total_horas_diarias' => 'int',
        'matricula' => '?string',
        'login' => '?string',
        'horario_entrada' => '?datetime',
        'horario_saida' => '?datetime',
        'valor_posto' => 'float',
        'valor_dia' => 'float',
        'valor_hora' => 'float',
    ];
}
