<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome_servico
 * @property int $id_estado
 * @property null|string $estado
 * @property int $id_municipio
 * @property null|string $municipio
 * @property string $localidade
 * @property int $codigo_numerico
 * @property string $nome_prestadora
 * @property int $codigo_tridigito
 * @property string $telefone_1
 * @property null|string $telefone_alternativo_1
 * @property null|string $telefone_alternativo_2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioTelefoneEmergencialEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome_servico' => 'string',
        'id_estado' => 'int',
        'estado' => '?string',
        'id_municipio' => 'int',
        'municipio' => '?string',
        'localidade' => 'string',
        'codigo_numerico' => 'int',
        'nome_prestadora' => 'string',
        'codigo_tridigito' => 'int',
        'telefone_1' => 'string',
        'telefone_alternativo_1' => '?string',
        'telefone_alternativo_2' => '?string',
    ];
}
