<?php

namespace App\Entities;

use App\Entities\Relations\IcomAlocacaoTrait;
use App\Entities\Relations\IcomAlocadoTrait;
use App\Entities\Relations\UsuarioAprovadorPagamentoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int $id_alocado
 * @property string $nome_usuario
 * @property Time|null $desconto_folha
 * @property Time|null $qtde_horas_mes
 * @property Time|null $qtde_horas_pagto
 * @property float|null $valor_total_pagto
 * @property int|null $id_usuario_aprovador_pagto
 * @property null|string $nome_aprovador_pagto
 * @property Time|null $data_aprovacao_pagto
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomAlocadoPagamentoEntity extends Entity
{
    use IcomAlocacaoTrait, IcomAlocadoTrait, UsuarioAprovadorPagamentoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_alocado' => 'int',
        'nome_usuario' => 'string',
        'desconto_folha' => '?datetime',
        'qtde_horas_mes' => '?datetime',
        'qtde_horas_pagto' => '?datetime',
        'valor_total_pagto' => '?float',
        'id_usuario_aprovador_pagto' => '?int',
        'nome_aprovador_pagto' => '?string',
        'data_aprovacao_pagto' => '?datetime',
    ];
}
