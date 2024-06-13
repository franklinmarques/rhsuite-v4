<?php

namespace App\Entities;

use App\Entities\Relations\EstadoTrait;
use App\Entities\Relations\MunicipioTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property null|string $local
 * @property null|string $endereco
 * @property int|null $numero
 * @property null|string $bairro
 * @property int|null $id_cidade
 * @property int|null $id_estado
 * @property null|string $latitude
 * @property null|string $longitude
 * @property null|string $email
 * @property null|string $usuario
 * @property null|string $senha
 * @property int $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class GeolocalizacaoEntity extends Entity
{
    use EstadoTrait, MunicipioTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'local' => '?string',
        'endereco' => '?string',
        'numero' => '?int',
        'bairro' => '?string',
        'id_cidade' => '?int',
        'id_estado' => '?int',
        'latitude' => '?string',
        'longitude' => '?string',
        'email' => '?string',
        'usuario' => '?string',
        'senha' => '?string',
        'ativo' => 'int-bool',
    ];
}
