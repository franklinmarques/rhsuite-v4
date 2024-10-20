<?php

namespace App\Entities;

use App\Models\IcomRecursoApoioComunicadoSubcategoriaModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_subcategoria
 * @property Time $data
 * @property string $numero
 * @property null|string $tipo
 * @property string $titulo
 * @property string $conteudo
 * @property UploadedFile|null $arquivo
 * @property null|string $palavras_chave
 * @property int|null $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioComunicadoSubcategoriaEntity|array|null $subcategoria
 */
class IcomRecursoApoioComunicadoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_subcategoria' => 'int',
        'data' => 'datetime',
        'numero' => 'string',
        'tipo' => '?string',
        'titulo' => 'string',
        'conteudo' => 'string',
        'arquivo' => '?file-old[arquivos.icom.videos]',
        'palavras_chave' => '?string',
        'ativo' => '?int-bool',
    ];

    public function getSubcategoria(): IcomRecursoApoioComunicadoSubcategoriaEntity|array|null
    {
        return $this->id_subcategoria ? (new IcomRecursoApoioComunicadoSubcategoriaModel)->find($this->id_subcategoria) : null;
    }
}
