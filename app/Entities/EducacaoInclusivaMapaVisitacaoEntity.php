<?php

namespace App\Entities;

use App\Models\EducacaoInclusivaMapaUnidadeModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_mapa_unidade
 * @property null|string $tipo_atividade
 * @property Time $data_visita
 * @property Time|null $data_visita_anterior
 * @property int|null $id_supervisor_visitante
 * @property null|string $supervisor_visitante
 * @property int|null $cliente
 * @property null|string $municipio
 * @property null|string $escola
 * @property int|null $unidade_visitada
 * @property null|string $prestadores_servicos_tratados
 * @property int|null $coordenador_responsavel
 * @property int|null $motivo_visita
 * @property float|null $gastos_materiais
 * @property null|string $sumario_visita
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaMapaUnidadeEntity|array|null $mapa_unidade
 * @property-read UsuarioEntity|array|null $usuario_supervisor_visitante
 */
class EducacaoInclusivaMapaVisitacaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_mapa_unidade' => 'int',
        'tipo_atividade' => '?string',
        'data_visita' => 'datetime',
        'data_visita_anterior' => '?datetime',
        'id_supervisor_visitante' => '?int',
        'supervisor_visitante' => '?string',
        'cliente' => '?int',
        'municipio' => '?string',
        'escola' => '?string',
        'unidade_visitada' => '?int',
        'prestadores_servicos_tratados' => '?string',
        'coordenador_responsavel' => '?int',
        'motivo_visita' => '?int',
        'gastos_materiais' => '?float',
        'sumario_visita' => '?string',
        'observacoes' => '?string',
    ];

    public function getMapaUnidade(): EducacaoInclusivaMapaUnidadeEntity|array|null
    {
        return $this->id_mapa_unidade ? (new EducacaoInclusivaMapaUnidadeModel)->find($this->id_mapa_unidade) : null;
    }

    public function getUsuarioSupervisorVisitante(): UsuarioEntity|array|null
    {
        return $this->id_supervisor_visitante ? (new UsuarioModel)->find($this->id_supervisor_visitante) : null;
    }
}
