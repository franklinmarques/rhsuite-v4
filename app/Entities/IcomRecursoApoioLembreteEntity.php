<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property Time $data
 * @property string $titulo
 * @property string $tipo
 * @property null|string $conteudo_texto
 * @property UploadedFile|null $arquivo_video
 * @property null|string $palavras_chave
 * @property int|null $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomRecursoApoioLembreteEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'datetime',
        'titulo' => 'string',
        'tipo' => 'string',
        'conteudo_texto' => '?string',
        'arquivo_video' => '?file-old[arquivos.icom.videos]',
        'palavras_chave' => '?string',
        'ativo' => '?int-bool',
    ];
}
