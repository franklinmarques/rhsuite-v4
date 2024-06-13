<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_atividade_scheduler
 * @property int|null $janeiro
 * @property int|null $fevereiro
 * @property int|null $marco
 * @property int|null $abril
 * @property int|null $maio
 * @property int|null $junho
 * @property int|null $julho
 * @property int|null $agosto
 * @property int|null $setembro
 * @property int|null $outubro
 * @property int|null $novembro
 * @property int|null $dezembro
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AtividadeSchedulerMesEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id_atividade_scheduler' => 'int',
        'janeiro' => '?int-bool',
        'fevereiro' => '?int-bool',
        'marco' => '?int-bool',
        'abril' => '?int-bool',
        'maio' => '?int-bool',
        'junho' => '?int-bool',
        'julho' => '?int-bool',
        'agosto' => '?int-bool',
        'setembro' => '?int-bool',
        'outubro' => '?int-bool',
        'novembro' => '?int-bool',
        'dezembro' => '?int-bool',
    ];
}
