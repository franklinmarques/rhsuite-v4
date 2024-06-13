<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $indice
 * @property string $descricao
 * @property string $tipo_resultado
 * @property string $caracteristicas_principais
 * @property string $tracos_comportamentais
 * @property string $pontos_fortes_titulo
 * @property string $pontos_fortes_descricao
 * @property string $pontos_melhoria_titulo
 * @property string $pontos_melhoria_descricao
 * @property string $motivacoes
 * @property string $valores
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoModeloPreferenciaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'indice' => 'string',
        'descricao' => 'string',
        'tipo_resultado' => 'string',
        'caracteristicas_principais' => 'string',
        'tracos_comportamentais' => 'string',
        'pontos_fortes_titulo' => 'string',
        'pontos_fortes_descricao' => 'string',
        'pontos_melhoria_titulo' => 'string',
        'pontos_melhoria_descricao' => 'string',
        'motivacoes' => 'string',
        'valores' => 'string',
    ];
}
