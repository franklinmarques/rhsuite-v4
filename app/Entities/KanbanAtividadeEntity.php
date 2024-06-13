<?php

namespace App\Entities;

use App\Entities\Relations\KanbanQuadroTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\KanbanColunaModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_quadro
 * @property int $id_usuario_responsavel
 * @property string $nome
 * @property null|string $descricao
 * @property int $ordem
 * @property string $status
 * @property int $id_etapa_atual
 * @property Time|null $data_limite
 * @property int|null $tempo_estimado
 * @property Time|null $tempo_gasto
 * @property Time $data_criacao
 * @property Time|null $data_fechamento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $usuario_responsavel
 * @property-read KanbanColunaEntity|array|null $etapa_atual
 */
class KanbanAtividadeEntity extends Entity
{
    use KanbanQuadroTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_quadro' => 'int',
        'id_usuario_responsavel' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'ordem' => 'int',
        'status' => 'string',
        'id_etapa_atual' => 'int',
        'data_limite' => '?datetime',
        'tempo_estimado' => '?int',
        'tempo_gasto' => '?datetime',
        'data_criacao' => 'datetime',
        'data_fechamento' => '?datetime',
    ];

    public function getUsuarioResponsavel(): UsuarioEntity|array|null
    {
        return $this->id_usuario_responsavel ? (new UsuarioModel)->find($this->id_usuario_responsavel) : null;
    }

    public function getEtapaAtual(): KanbanColunaEntity|array|null
    {
        return $this->id_etapa_atual ? (new KanbanColunaModel)->find($this->id_etapa_atual) : null;
    }
}
