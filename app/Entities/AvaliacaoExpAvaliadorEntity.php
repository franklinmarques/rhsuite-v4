<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpAvaliadoTrait;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_avaliado
 * @property int $id_avaliador
 * @property Time $data_avaliacao
 * @property int|null $id_evento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $avaliador
 */
class AvaliacaoExpAvaliadorEntity extends Entity
{
    use AvaliacaoExpAvaliadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_avaliado' => 'int',
        'id_avaliador' => 'int',
        'data_avaliacao' => 'datetime',
        'id_evento' => '?int',
    ];

    public function getAvaliador(): UsuarioEntity|array|null
    {
        return $this->id_avaliador ? (new UsuarioModel)->find($this->id_avaliador) : null;
    }
}
