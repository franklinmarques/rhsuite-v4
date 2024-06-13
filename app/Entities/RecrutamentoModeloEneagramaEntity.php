<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $tipo_personalidade
 * @property string $tipo_eneagramatico
 * @property string $perfil_sensorial
 * @property string $nivel_interacao
 * @property string $ponto_foco
 * @property string $agentes_positivos
 * @property string $agentes_negativos
 * @property string $elemento_compulsivo
 * @property string $caracteristicas_positivas
 * @property string $caracteristicas_negativas
 * @property string $acao_prioritaria
 * @property string $vicios
 * @property string $desdobramentos_negativos
 * @property string $areas_atuacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoModeloEneagramaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'tipo_personalidade' => 'string',
        'tipo_eneagramatico' => 'string',
        'perfil_sensorial' => 'string',
        'nivel_interacao' => 'string',
        'ponto_foco' => 'string',
        'agentes_positivos' => 'string',
        'agentes_negativos' => 'string',
        'elemento_compulsivo' => 'string',
        'caracteristicas_positivas' => 'string',
        'caracteristicas_negativas' => 'string',
        'acao_prioritaria' => 'string',
        'vicios' => 'string',
        'desdobramentos_negativos' => 'string',
        'areas_atuacao' => 'string',
    ];
}
