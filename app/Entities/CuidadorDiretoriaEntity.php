<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioCoordenadorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property null|string $alias
 * @property int $id_empresa
 * @property string $depto
 * @property string $municipio
 * @property string $contrato
 * @property int|null $id_coordenador
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $coordenador
 */
class CuidadorDiretoriaEntity extends Entity
{
    use UsuarioCoordenadorTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'alias' => '?string',
        'id_empresa' => 'int',
        'depto' => 'string',
        'municipio' => 'string',
        'contrato' => 'string',
        'id_coordenador' => '?int',
    ];
}
