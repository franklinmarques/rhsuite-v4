<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_departamento
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmpresaAreaEntity extends Entity
{
    use EmpresaDepartamentoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_departamento' => '?int',
        'nome' => 'string',
    ];
}
