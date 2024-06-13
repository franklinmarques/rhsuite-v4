<?php

namespace App\Entities;

use App\Entities\Relations\AvaliacaoExpModeloTrait;
use App\Models\AvaliacaoExpModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_modelo
 * @property int $id_avaliado
 * @property int|null $id_supervisor
 * @property Time $data_atividades
 * @property int $nota_corte
 * @property null|string $observacoes
 * @property int|null $id_avaliacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $avaliado
 * @property-read UsuarioEntity|array|null $supervisor
 * @property-read AvaliacaoExpEntity|array|null $avaliacao_exp
 */
class AvaliacaoExpAvaliadoEntity extends Entity
{
    use AvaliacaoExpModeloTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_avaliado' => 'int',
        'id_supervisor' => '?int',
        'data_atividades' => 'datetime',
        'nota_corte' => 'int',
        'observacoes' => '?string',
        'id_avaliacao' => '?int',
    ];

    public function getAvaliacaoExp(): AvaliacaoExpEntity|array|null
    {
        return $this->id_avaliacao ? (new AvaliacaoExpModel)->find($this->id_avaliacao) : null;
    }

    public function getAvaliado(): UsuarioEntity|array|null
    {
        return $this->id_avaliado ? (new UsuarioModel)->find($this->id_avaliado) : null;
    }

    public function getSupervisor(): UsuarioEntity|array|null
    {
        return $this->id_supervisor ? (new UsuarioModel)->find($this->id_supervisor) : null;
    }
}
