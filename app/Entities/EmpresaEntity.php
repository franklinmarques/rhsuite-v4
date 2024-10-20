<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_usuario
 * @property string $nome
 * @property string $url
 * @property UploadedFile $foto
 * @property UploadedFile|null $foto_descricao
 * @property null|string $cabecalho
 * @property UploadedFile $imagem_inicial
 * @property int $tipo_tela_inicial
 * @property UploadedFile|null $imagem_fundo
 * @property UploadedFile|null $video_fundo
 * @property UploadedFile|null $assinatura_digital
 * @property null|string $hash_acesso
 * @property int|null $max_colaboradores
 * @property int|null $visualizacao_pilula_conhecimento
 * @property int|null $visualizacao_rodape
 * @property int|null $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EmpresaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id_usuario' => 'int',
        'nome' => 'string',
        'url' => 'string',
        'foto' => 'file-old[imagens.usuarios]',
        'foto_descricao' => '?file-old[imagens.usuarios]',
        'cabecalho' => '?string',
        'imagem_inicial' => 'file-old[imagens.usuarios]',
        'tipo_tela_inicial' => 'int-bool',
        'imagem_fundo' => '?file-old[imagens.usuarios]',
        'video_fundo' => '?file-old[imagens.usuarios]',
        'assinatura_digital' => '?file-old[imagens.usuarios]',
        'hash_acesso' => '?string',
        'max_colaboradores' => '?int',
        'visualizacao_pilula_conhecimento' => '?int-bool',
        'visualizacao_rodape' => '?int-bool',
        'status' => '?int',
    ];
}
