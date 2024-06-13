<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_usuario
 * @property string $nome
 * @property string $url
 * @property string $foto
 * @property null|string $foto_descricao
 * @property null|string $cabecalho
 * @property string $imagem_inicial
 * @property int $tipo_tela_inicial
 * @property null|string $imagem_fundo
 * @property null|string $video_fundo
 * @property null|string $assinatura_digital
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
        'foto' => 'string',
        'foto_descricao' => '?string',
        'cabecalho' => '?string',
        'imagem_inicial' => 'string',
        'tipo_tela_inicial' => 'int-bool',
        'imagem_fundo' => '?string',
        'video_fundo' => '?string',
        'assinatura_digital' => '?string',
        'hash_acesso' => '?string',
        'max_colaboradores' => '?int',
        'visualizacao_pilula_conhecimento' => '?int-bool',
        'visualizacao_rodape' => '?int-bool',
        'status' => '?int',
    ];
}
