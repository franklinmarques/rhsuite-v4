<?php

namespace App\Entities;

use App\Entities\Relations\IcomRecursoApoioTelefoneUtilClienteTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property string $nome
 * @property null|string $telefone_1
 * @property null|string $telefone_2
 * @property null|string $url
 * @property null|string $observacoes
 * @property null|string $campo_extra
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioTelefoneUtilServicoEntity extends Entity
{
    use IcomRecursoApoioTelefoneUtilClienteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'nome' => 'string',
        'telefone_1' => '?string',
        'telefone_2' => '?string',
        'url' => '?string',
        'observacoes' => '?string',
        'campo_extra' => '?string',
    ];
}
