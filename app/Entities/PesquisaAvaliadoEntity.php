<?php

namespace App\Entities;

use App\Entities\Relations\PesquisaTrait;
use App\Entities\Relations\UsuarioAvaliadoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_pesquisa
 * @property int $id_avaliado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaAvaliadoEntity extends Entity
{
    use PesquisaTrait, UsuarioAvaliadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_pesquisa' => 'int',
        'id_avaliado' => 'int',
    ];
}
