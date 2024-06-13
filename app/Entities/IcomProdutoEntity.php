<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_setor
 * @property string $codigo
 * @property string $nome
 * @property string $tipo
 * @property int|null $dupla
 * @property float $preco
 * @property float|null $custo
 * @property string $tipo_cobranca
 * @property null|string $centro_custo
 * @property null|string $complementos
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomProdutoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_setor' => 'int',
        'codigo' => 'string',
        'nome' => 'string',
        'tipo' => 'string',
        'dupla' => '?int-bool',
        'preco' => 'float',
        'custo' => '?float',
        'tipo_cobranca' => 'string',
        'centro_custo' => '?string',
        'complementos' => '?string',
    ];
}
