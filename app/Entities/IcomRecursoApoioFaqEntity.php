<?php

namespace App\Entities;

use App\Models\IcomRecursoApoioFaqClienteModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property int $id_faq_cliente
 * @property Time $data
 * @property null|string $formato
 * @property string $titulo
 * @property null|string $pergunta
 * @property null|string $resposta
 * @property UploadedFile|null $arquivo_video
 * @property null|string $palavras_chave
 * @property int|null $ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioFaqClienteEntity|array|null $faq_cliente
 */
class IcomRecursoApoioFaqEntity extends Entity
{
    protected $datamap = ['id_faq_cliente' => 'id_cliente'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'data' => 'datetime',
        'formato' => '?string',
        'titulo' => 'string',
        'pergunta' => '?string',
        'resposta' => '?string',
        'arquivo_video' => '?file-old[arquivos.icom.videos]',
        'palavras_chave' => '?string',
        'ativo' => '?int-bool',
    ];

    /**
     * @return IcomRecursoApoioFaqClienteEntity|array|null
     * @todo Renomear campo para "id_faq_cliente"
     */
    public function getFaqCliente(): IcomRecursoApoioFaqClienteEntity|array|null
    {
        return $this->id_cliente ? (new IcomRecursoApoioFaqClienteModel)->find($this->id_cliente) : null;
    }
}
