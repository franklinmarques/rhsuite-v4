<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Auth;
use App\Libraries\Entity;
use App\Models\EadClienteModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $cliente
 * @property string $email
 * @property string $senha
 * @property string $token
 * @property UploadedFile|null $foto
 * @property Time $data_cadastro
 * @property Time|null $data_edicao
 * @property int $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EadClienteEntity extends Entity implements AuthEntityInterface
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'cliente' => 'string',
        'email' => 'string',
        'senha' => 'string',
        'token' => 'string',
        'foto' => '?file-old[imagens.usuarios]',
        'data_cadastro' => 'datetime',
        'data_edicao' => '?datetime',
        'status' => 'int',
    ];

    public function model(): EadClienteModel
    {
        return new EadClienteModel;
    }

    public function setSenha(string $value): void
    {
        $this->attributes['senha'] = Auth::encryptPassword($value);
    }
}
