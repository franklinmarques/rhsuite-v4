<?php

namespace App\Entities;

use App\Models\AtividadeWorkflowModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_workflow
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property AtividadeWorkflowEntity|array|null $atividade_etapa
 */
class AtividadeEtapaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_workflow' => 'int',
        'nome' => 'string',
    ];

    public function getAtividadeWorkflow(): AtividadeWorkflowEntity|array|null
    {
        return $this->id_workflow ? (new AtividadeWorkflowModel)->find($this->id_workflow) : null;
    }
}
