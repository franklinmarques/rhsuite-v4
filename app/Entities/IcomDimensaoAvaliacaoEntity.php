<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property float|null $peso_comportamental_1
 * @property float|null $peso_comportamental_2
 * @property float|null $peso_comportamental_3
 * @property float|null $peso_comportamental_4
 * @property float|null $peso_comportamental_5
 * @property float|null $peso_comportamental_6
 * @property null|string $descricao_comportamental_1
 * @property null|string $descricao_comportamental_2
 * @property null|string $descricao_comportamental_3
 * @property null|string $descricao_comportamental_4
 * @property null|string $descricao_comportamental_5
 * @property null|string $descricao_comportamental_6
 * @property float|null $peso_qualidade_1
 * @property float|null $peso_qualidade_2
 * @property float|null $peso_qualidade_3
 * @property float|null $peso_qualidade_4
 * @property float|null $peso_qualidade_5
 * @property float|null $peso_qualidade_6
 * @property float|null $peso_qualidade_7
 * @property float|null $peso_qualidade_8
 * @property float|null $peso_qualidade_9
 * @property float|null $peso_qualidade_10
 * @property float|null $peso_qualidade_11
 * @property float|null $peso_qualidade_12
 * @property float|null $peso_qualidade_13
 * @property float|null $peso_qualidade_14
 * @property float|null $peso_qualidade_15
 * @property null|string $descricao_qualidade_1
 * @property null|string $descricao_qualidade_2
 * @property null|string $descricao_qualidade_3
 * @property null|string $descricao_qualidade_4
 * @property null|string $descricao_qualidade_5
 * @property null|string $descricao_qualidade_6
 * @property null|string $descricao_qualidade_7
 * @property null|string $descricao_qualidade_8
 * @property null|string $descricao_qualidade_9
 * @property null|string $descricao_qualidade_10
 * @property null|string $descricao_qualidade_11
 * @property null|string $descricao_qualidade_12
 * @property null|string $descricao_qualidade_13
 * @property null|string $descricao_qualidade_14
 * @property null|string $descricao_qualidade_15
 * @property float|null $peso_infraestrutura_1
 * @property float|null $peso_infraestrutura_2
 * @property float|null $peso_infraestrutura_3
 * @property float|null $peso_infraestrutura_4
 * @property float|null $peso_infraestrutura_5
 * @property float|null $peso_infraestrutura_6
 * @property float|null $peso_infraestrutura_7
 * @property float|null $peso_infraestrutura_8
 * @property null|string $descricao_infraestrutura_1
 * @property null|string $descricao_infraestrutura_2
 * @property null|string $descricao_infraestrutura_3
 * @property null|string $descricao_infraestrutura_4
 * @property null|string $descricao_infraestrutura_5
 * @property null|string $descricao_infraestrutura_6
 * @property null|string $descricao_infraestrutura_7
 * @property null|string $descricao_infraestrutura_8
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomDimensaoAvaliacaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'peso_comportamental_1' => '?float',
        'peso_comportamental_2' => '?float',
        'peso_comportamental_3' => '?float',
        'peso_comportamental_4' => '?float',
        'peso_comportamental_5' => '?float',
        'peso_comportamental_6' => '?float',
        'descricao_comportamental_1' => '?string',
        'descricao_comportamental_2' => '?string',
        'descricao_comportamental_3' => '?string',
        'descricao_comportamental_4' => '?string',
        'descricao_comportamental_5' => '?string',
        'descricao_comportamental_6' => '?string',
        'peso_qualidade_1' => '?float',
        'peso_qualidade_2' => '?float',
        'peso_qualidade_3' => '?float',
        'peso_qualidade_4' => '?float',
        'peso_qualidade_5' => '?float',
        'peso_qualidade_6' => '?float',
        'peso_qualidade_7' => '?float',
        'peso_qualidade_8' => '?float',
        'peso_qualidade_9' => '?float',
        'peso_qualidade_10' => '?float',
        'peso_qualidade_11' => '?float',
        'peso_qualidade_12' => '?float',
        'peso_qualidade_13' => '?float',
        'peso_qualidade_14' => '?float',
        'peso_qualidade_15' => '?float',
        'descricao_qualidade_1' => '?string',
        'descricao_qualidade_2' => '?string',
        'descricao_qualidade_3' => '?string',
        'descricao_qualidade_4' => '?string',
        'descricao_qualidade_5' => '?string',
        'descricao_qualidade_6' => '?string',
        'descricao_qualidade_7' => '?string',
        'descricao_qualidade_8' => '?string',
        'descricao_qualidade_9' => '?string',
        'descricao_qualidade_10' => '?string',
        'descricao_qualidade_11' => '?string',
        'descricao_qualidade_12' => '?string',
        'descricao_qualidade_13' => '?string',
        'descricao_qualidade_14' => '?string',
        'descricao_qualidade_15' => '?string',
        'peso_infraestrutura_1' => '?float',
        'peso_infraestrutura_2' => '?float',
        'peso_infraestrutura_3' => '?float',
        'peso_infraestrutura_4' => '?float',
        'peso_infraestrutura_5' => '?float',
        'peso_infraestrutura_6' => '?float',
        'peso_infraestrutura_7' => '?float',
        'peso_infraestrutura_8' => '?float',
        'descricao_infraestrutura_1' => '?string',
        'descricao_infraestrutura_2' => '?string',
        'descricao_infraestrutura_3' => '?string',
        'descricao_infraestrutura_4' => '?string',
        'descricao_infraestrutura_5' => '?string',
        'descricao_infraestrutura_6' => '?string',
        'descricao_infraestrutura_7' => '?string',
        'descricao_infraestrutura_8' => '?string',
    ];
}
