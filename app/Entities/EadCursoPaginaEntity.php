<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoTrait;
use App\Models\EadCursoPaginaModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_curso
 * @property int $ordem
 * @property string $modulo
 * @property string $titulo
 * @property null|string $conteudo
 * @property UploadedFile|null $pdf
 * @property null|string $url
 * @property UploadedFile|null $arquivo_video
 * @property int|null $categoria_biblioteca
 * @property null|string $titulo_biblioteca
 * @property null|string $tags_biblioteca
 * @property int|null $biblioteca
 * @property UploadedFile|null $audio
 * @property UploadedFile|null $video
 * @property int $autoplay
 * @property int|null $nota_corte
 * @property int|null $id_pagina_aprovacao
 * @property int|null $id_pagina_reprovacao
 * @property null|string $aleatorizacao
 * @property Time $data_cadastro
 * @property Time|null $data_editado
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read self|array|null $pagina_aprovacao
 * @property-read self|array|null $pagina_reprovacao
 * @property-read self|array|null $copia
 */
class EadCursoPaginaEntity extends Entity
{
    use EadCursoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_curso' => 'int',
        'ordem' => 'int',
        'modulo' => 'string',
        'titulo' => 'string',
        'conteudo' => '?string',
        'pdf' => '?file-old[arquivos.pdf]',
        'url' => '?string',
        'arquivo_video' => '?file-old[arquivos.videos]',
        'categoria_biblioteca' => '?int',
        'titulo_biblioteca' => '?string',
        'tags_biblioteca' => '?string',
        'biblioteca' => '?int',
        'audio' => '?file-old[arquivos.media]',
        'video' => '?file-old[arquivos.media]',
        'autoplay' => 'int',
        'nota_corte' => '?int',
        'id_pagina_aprovacao' => '?int',
        'id_pagina_reprovacao' => '?int',
        'aleatorizacao' => '?string',
        'data_cadastro' => 'datetime',
        'data_editado' => '?datetime',
        'id_copia' => '?int',
    ];

    public function getPaginaAprovacao(): self|array|null
    {
        return $this->id_pagina_aprovacao ? (new EadCursoPaginaModel)->find($this->id_pagina_aprovacao) : null;
    }

    public function getPaginaReprovacao(): self|array|null
    {
        return $this->id_pagina_reprovacao ? (new EadCursoPaginaModel)->find($this->id_pagina_reprovacao) : null;
    }

    public function getCopia(): self|array|null
    {
        return $this->id_copia ? (new EadCursoPaginaModel)->find($this->id_copia) : null;
    }
}
