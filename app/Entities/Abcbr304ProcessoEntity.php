<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int|null $id_menu
 * @property string $url_pagina
 * @property string $orientacoes_gerais
 * @property null|string $nome_processo_1
 * @property null|string $nome_processo_2
 * @property null|string $arquivo_processo_1
 * @property null|string $arquivo_processo_2
 * @property null|string $nome_documentacao_1
 * @property null|string $nome_documentacao_2
 * @property null|string $arquivo_documentacao_1
 * @property null|string $arquivo_documentacao_2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class Abcbr304ProcessoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_menu' => '?int',
        'url_pagina' => 'string',
        'orientacoes_gerais' => 'string',
        'nome_processo_1' => '?string',
        'nome_processo_2' => '?string',
        'arquivo_processo_1' => '?string',
        'arquivo_processo_2' => '?string',
        'nome_documentacao_1' => '?string',
        'nome_documentacao_2' => '?string',
        'arquivo_documentacao_1' => '?string',
        'arquivo_documentacao_2' => '?string',
    ];
}
