<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property string $atividades_desenvolvidas
 * @property string $realizadores
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioIntegracaoEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'atividades_desenvolvidas' => 'string',
        'realizadores' => 'string',
        'observacoes' => '?string',
    ];
}
