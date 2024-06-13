<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data_assinatura
 * @property int $id_depto
 * @property int $id_area
 * @property int $id_setor
 * @property int $id_cargo
 * @property int $id_funcao
 * @property null|string $contrato
 * @property float $valor_posto
 * @property float|null $conversor_dia
 * @property float|null $conversor_hora
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioContratoEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_assinatura' => 'datetime',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'id_cargo' => 'int',
        'id_funcao' => 'int',
        'contrato' => '?string',
        'valor_posto' => 'float',
        'conversor_dia' => '?float',
        'conversor_hora' => '?float',
    ];
}
