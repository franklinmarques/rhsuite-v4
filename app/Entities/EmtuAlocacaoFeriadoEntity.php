<?php

namespace App\Entities;

use App\Entities\Relations\EmtuAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property Time $data
 * @property string $status
 * @property int|null $qtde_novos_processos
 * @property int|null $qtde_analistas
 * @property int|null $qtde_processos_tratados_dia
 * @property int|null $qtde_pagamentos
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmtuAlocacaoFeriadoEntity extends Entity
{
    use EmtuAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'data' => 'datetime',
        'status' => 'string',
        'qtde_novos_processos' => '?int',
        'qtde_analistas' => '?int',
        'qtde_processos_tratados_dia' => '?int',
        'qtde_pagamentos' => '?int',
    ];
}
