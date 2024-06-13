<?php

namespace App\Entities;

use App\Entities\Relations\AnalisePercepcaoConcorrenteTrait;
use App\Entities\Relations\AnalisePercepcaoGrupoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AnalisePercepcaoGrupoConcorrenteEntity extends Entity
{
    use AnalisePercepcaoConcorrenteTrait, AnalisePercepcaoGrupoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_grupo' => 'int',
        'id_concorrente' => 'int',
    ];
}
