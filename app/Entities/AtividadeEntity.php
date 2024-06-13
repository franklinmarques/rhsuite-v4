<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Models\AtividadeModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_atividade_mae
 * @property int $id_usuario
 * @property string $tipo
 * @property int $prioridade
 * @property null|string $cliente_solicitante
 * @property string $atividade
 * @property Time $data_cadastro
 * @property Time $data_limite
 * @property Time $data_lembrete
 * @property Time|null $data_fechamento
 * @property int $status
 * @property null|string $observacoes
 * @property null|string $proximos_passos
 * @property null|string $pendencias
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read self|array|null $atividade_mae
 * @property-read self[]|array $atividades_filhas
 */
class AtividadeEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_atividade_mae' => '?int',
        'id_usuario' => 'int',
        'tipo' => 'string',
        'prioridade' => 'int',
        'cliente_solicitante' => '?string',
        'atividade' => 'string',
        'data_cadastro' => 'datetime',
        'data_limite' => 'datetime',
        'data_lembrete' => 'datetime',
        'data_fechamento' => '?datetime',
        'status' => 'int',
        'observacoes' => '?string',
        'proximos_passos' => '?string',
        'pendencias' => '?string',
    ];

    public function getAtividadeMae(): AtividadeEntity|array|null
    {
        return $this->id_atividade_mae ? (new AtividadeModel)->find($this->id_atividade_mae) : null;
    }

    public function getAtividadesFilhas(): AtividadeEntity|array
    {
        return $this->id ? (new AtividadeModel)->where(['id_atividade_mae' => $this->id])->findAll() : [];
    }
}
