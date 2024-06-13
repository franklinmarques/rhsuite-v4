<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property string $nome
 * @property null|string $descricao
 * @property Time|null $data_inicio
 * @property Time|null $data_termino
 * @property null|string $observacao
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PdiEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'data_inicio' => '?datetime',
        'data_termino' => '?datetime',
        'observacao' => '?string',
        'status' => '?string',
    ];
}
