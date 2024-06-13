<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpAvaliadorTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_avaliador
 * @property null|string $pontos_fortes
 * @property null|string $pontos_fracos
 * @property null|string $observacoes
 * @property Time|null $data
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AvaliacaoExpDesempenhoEntity extends Entity
{
    use AvaliacaoExpAvaliadorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id_avaliador' => 'int',
        'pontos_fortes' => '?string',
        'pontos_fracos' => '?string',
        'observacoes' => '?string',
        'data' => '?datetime',
    ];
}
