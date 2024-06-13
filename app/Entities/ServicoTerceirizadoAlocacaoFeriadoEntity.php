<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property Time $data
 * @property null|string $status
 * @property int|null $qtde_novos_processos
 * @property int|null $qtde_analistas
 * @property int|null $qtde_processos_analisados
 * @property int|null $qtde_pagamentos
 * @property int|null $qtde_linhas_analisadas
 * @property int|null $qtde_retornos
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class ServicoTerceirizadoAlocacaoFeriadoEntity extends Entity
{
    use ServicoTerceirizadoAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'data' => 'datetime',
        'status' => '?string',
        'qtde_novos_processos' => '?int',
        'qtde_analistas' => '?int',
        'qtde_processos_analisados' => '?int',
        'qtde_pagamentos' => '?int',
        'qtde_linhas_analisadas' => '?int',
        'qtde_retornos' => '?int',
    ];
}
