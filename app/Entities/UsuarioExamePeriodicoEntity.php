<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data_programada
 * @property Time|null $data_realizacao
 * @property Time|null $data_entrega
 * @property Time|null $data_entrega_copia
 * @property null|string $local_exame
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioExamePeriodicoEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_programada' => 'datetime',
        'data_realizacao' => '?datetime',
        'data_entrega' => '?datetime',
        'data_entrega_copia' => '?datetime',
        'local_exame' => '?string',
        'observacoes' => '?string',
    ];
}
