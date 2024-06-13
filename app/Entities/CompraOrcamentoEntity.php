<?php

namespace App\Entities;

use App\Entities\Relations\CompraSubtipoFornecedorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int|null $id_requisicao
 * @property Time $data
 * @property int $tipo
 * @property int|null $id_subtipo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CompraOrcamentoEntity extends Entity
{
    use CompraSubtipoFornecedorTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_requisicao' => '?int',
        'data' => 'datetime',
        'tipo' => 'int-bool',
        'id_subtipo' => '?int',
    ];
}
