<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_area
 * @property string $nome
 * @property null|string $cnpj
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmpresaSetorEntity extends Entity
{
    use EmpresaAreaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_area' => '?int',
        'nome' => 'string',
        'cnpj' => '?string',
    ];
}
