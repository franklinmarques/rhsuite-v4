<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property Time $date_from
 * @property Time $date_to
 * @property int $type
 * @property string $title
 * @property string $description
 * @property null|string $link
 * @property null|string $color
 * @property int $status
 * @property int|null $id_usuario
 * @property int|null $id_usuario_referenciado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EventoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'date_from' => 'datetime',
        'date_to' => 'datetime',
        'type' => 'int',
        'title' => 'string',
        'description' => 'string',
        'link' => '?string',
        'color' => '?string',
        'status' => 'int',
        'id_usuario' => '?int',
        'id_usuario_referenciado' => '?int',
    ];
}
