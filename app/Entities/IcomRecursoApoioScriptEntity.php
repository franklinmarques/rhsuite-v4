<?php

namespace App\Entities;

use App\Models\IcomRecursoApoioScriptTipoModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_tipo
 * @property int $id_script_tipo
 * @property Time $data
 * @property null|string $formato
 * @property string $titulo
 * @property null|string $conteudo
 * @property UploadedFile|null $arquivo_video
 * @property UploadedFile|null $arquivo_pdf
 * @property null|string $palavras_chave
 * @property int|null $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioScriptTipoEntity|array|null $script_tipo
 */
class IcomRecursoApoioScriptEntity extends Entity
{
    protected $datamap = ['id_script_tipo' => 'id_tipo'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_tipo' => 'int',
        'data' => 'datetime',
        'formato' => '?string',
        'titulo' => 'string',
        'conteudo' => '?string',
        'arquivo_video' => '?file-old[arquivos.icom.videos]',
        'arquivo_pdf' => '?file-old[arquivos.icom.pdf]',
        'palavras_chave' => '?string',
        'ativo' => '?int-bool',
    ];

    /**
     * @return IcomRecursoApoioScriptTipoEntity|array|null
     * @todo Renomear campo para "id_script_tipo"
     */
    public function getScriptTipo(): IcomRecursoApoioScriptTipoEntity|array|null
    {
        return $this->id_tipo ? (new IcomRecursoApoioScriptTipoModel)->find($this->id_tipo) : null;
    }
}
