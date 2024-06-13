<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoModeloTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_candidato
 * @property int $id_modelo
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property int|null $minutos_duracao
 * @property null|string $aleatorizacao
 * @property Time|null $data_acesso
 * @property Time|null $data_envio
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoTesteEntity extends Entity
{
    use RecrutamentoModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_candidato' => 'int',
        'id_modelo' => 'int',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'minutos_duracao' => '?int',
        'aleatorizacao' => '?string',
        'data_acesso' => '?datetime',
        'data_envio' => '?datetime',
        'status' => '?string',
    ];
}
