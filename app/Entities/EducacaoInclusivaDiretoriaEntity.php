<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioCoordenadorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property null|string $alias
 * @property int $id_empresa
 * @property string $depto
 * @property string $municipio
 * @property null|string $telefone
 * @property int|null $id_coordenador
 * @property null|string $nome_supervisor
 * @property null|string $email_supervisor
 * @property null|string $nome_coordenador
 * @property null|string $email_coordenador
 * @property null|string $nome_administrativo
 * @property null|string $email_administrativo
 * @property null|string $depto_cliente
 * @property null|string $cargo_coordenador
 * @property null|string $cargo_supervisor
 * @property UploadedFile|null $assinatura_digital_coordenador
 * @property null|string $senha_exclusao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaDiretoriaEntity extends Entity
{
    use UsuarioCoordenadorTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'alias' => '?string',
        'id_empresa' => 'int',
        'depto' => 'string',
        'municipio' => 'string',
        'telefone' => '?string',
        'id_coordenador' => '?int',
        'nome_supervisor' => '?string',
        'email_supervisor' => '?string',
        'nome_coordenador' => '?string',
        'email_coordenador' => '?string',
        'nome_administrativo' => '?string',
        'email_administrativo' => '?string',
        'depto_cliente' => '?string',
        'cargo_coordenador' => '?string',
        'cargo_supervisor' => '?string',
        'assinatura_digital_coordenador' => '?file-old[arquivos.ei.assinatura_digital]',
        'senha_exclusao' => '?string',
    ];
}
