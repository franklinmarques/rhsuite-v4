<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Auth;
use App\Libraries\Entity;
use App\Models\CandidatoModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property Time|null $data_nascimento
 * @property null|string $sexo
 * @property int|null $estado_civil
 * @property null|string $nome_mae
 * @property null|string $nome_pai
 * @property null|string $cpf
 * @property null|string $rg
 * @property null|string $pis
 * @property null|string $logradouro
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property int|null $cidade
 * @property int|null $estado
 * @property null|string $cep
 * @property int|null $escolaridade
 * @property int|null $deficiencia
 * @property UploadedFile|null $foto
 * @property string $telefone
 * @property string $email
 * @property string $senha
 * @property string $token
 * @property Time|null $data_inscricao
 * @property null|string $fonte_contratacao
 * @property Time|null $data_edicao
 * @property string $nivel_acesso
 * @property null|string $url
 * @property UploadedFile|null $arquivo_curriculo
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class CandidatoEntity extends Entity implements AuthEntityInterface
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data_nascimento' => '?datetime',
        'sexo' => '?string',
        'estado_civil' => '?int',
        'nome_mae' => '?string',
        'nome_pai' => '?string',
        'cpf' => '?string',
        'rg' => '?string',
        'pis' => '?string',
        'logradouro' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'cidade' => '?int',
        'estado' => '?int',
        'cep' => '?string',
        'escolaridade' => '?int',
        'deficiencia' => '?int',
        'foto' => '?file-old[imagens.usuarios]',
        'telefone' => 'string',
        'email' => 'string',
        'senha' => 'string',
        'token' => 'string',
        'data_inscricao' => '?datetime',
        'fonte_contratacao' => '?string',
        'data_edicao' => '?datetime',
        'nivel_acesso' => 'string',
        'url' => '?string',
        'arquivo_curriculo' => '?file-old[imagens.usuarios]',
        'status' => 'string',
    ];

    public function model(): CandidatoModel
    {
        return new CandidatoModel;
    }

    public function setSenha(string $value): void
    {
        $this->attributes['senha'] = Auth::encryptPassword($value);
    }
}
