<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpAvaliadoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_avaliado
 * @property null|string $pontos_fortes
 * @property null|string $pontos_fracos
 * @property null|string $feedback1
 * @property Time|null $data_feedback1
 * @property null|string $feedback2
 * @property Time|null $data_feedback2
 * @property null|string $feedback3
 * @property Time|null $data_feedback3
 * @property null|string $parecer_final
 * @property Time|null $data
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AvaliacaoExpPeriodoEntity extends Entity
{
    use AvaliacaoExpAvaliadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id_avaliado' => 'int',
        'pontos_fortes' => '?string',
        'pontos_fracos' => '?string',
        'feedback1' => '?string',
        'data_feedback1' => '?datetime',
        'feedback2' => '?string',
        'data_feedback2' => '?datetime',
        'feedback3' => '?string',
        'data_feedback3' => '?datetime',
        'parecer_final' => '?string',
        'data' => '?datetime',
    ];
}
