<?php

namespace App\Entities;

use App\Entities\Relations\PapdPacienteTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Models\PapdAtividadeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $id_paciente
 * @property int $id_atividade
 * @property Time $data_atendimento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read PapdAtividadeEntity|array|null $atividade
 */
class PapdAtendimentoEntity extends Entity
{
    use PapdPacienteTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_paciente' => 'int',
        'id_atividade' => 'int',
        'data_atendimento' => 'datetime',
    ];

    public function getAtividade(): PapdAtividadeEntity|array|null
    {
        return $this->id_atividade ? (new PapdAtividadeModel)->find($this->id_atividade) : null;
    }
}
