<?php

namespace App\Entities;

use App\Models\KanbanAtividadeModel;
use App\Models\KanbanColunaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_atividade
 * @property int $id_coluna
 * @property string $status
 * @property Time $data_inicio
 * @property Time|null $data_termino
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read KanbanAtividadeEntity|array|null $atividade
 * @property-read KanbanColunaEntity|array|null $coluna
 */
class KanbanEtapaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_atividade' => 'int',
        'id_coluna' => 'int',
        'status' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => '?datetime',
    ];

    public function getAtividade(): KanbanAtividadeEntity|array|null
    {
        return $this->id_atividade ? (new KanbanAtividadeModel)->find($this->id_atividade) : null;
    }

    public function getColuna(): KanbanColunaEntity|array|null
    {
        return $this->id_coluna ? (new KanbanColunaModel)->find($this->id_coluna) : null;
    }
}
