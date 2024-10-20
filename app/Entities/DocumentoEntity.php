<?php

namespace App\Entities;

use App\Libraries\Entity;
use App\Models\DocumentoTipoModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int|null $id_tipo
 * @property int|null $id_colaborador
 * @property Time $data_cadastro
 * @property string $descricao
 * @property UploadedFile|null $arquivo
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read DocumentoTipoEntity|null $tipo
 */
class DocumentoEntity extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_tipo' => '?int',
        'id_colaborador' => '?int',
        'data_cadastro' => 'datetime',
        'descricao' => 'string',
        'arquivo' => '?file-old[arquivos.documentos.colaborador]',
        'observacoes' => '?string',
    ];

    public function __construct(?array $data = null)
    {
        $this->updateCastArquivo();
        parent::__construct($data);
    }

    private function updateCastArquivo(): void
    {
        $categoria = $this->tipo?->categoria;
        if ($categoria == 1) {
            $this->casts['arquivo'] = '?file-old[arquivos.documentos.colaborador]';
        } elseif ($categoria == 2) {
            $this->casts['arquivo'] = '?file-old[arquivos.documentos.organizacao]';
        }
    }

    public function getTipo(): DocumentoTipoEntity|array|null
    {
        return $this->id_tipo ? (new DocumentoTipoModel)->find($this->id_tipo) : null;
    }

    public function setIdTipo(?int $value): void
    {
        $this->attributes['id_tipo'] = $value;
        if ($this->hasChanged('id_tipo')) {
            $this->updateCastArquivo();
        }
    }
}
