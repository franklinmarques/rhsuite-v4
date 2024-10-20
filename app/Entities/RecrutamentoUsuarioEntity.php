<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Auth;
use App\Libraries\Entity;
use App\Models\RecrutamentoUsuarioModel;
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
 * @property null|string $rg_orgao_emissor
 * @property Time|null $rg_data_emissao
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
 * @property null|string $email
 * @property null|string $senha
 * @property string $token
 * @property Time|null $data_inscricao
 * @property null|string $fonte_contratacao
 * @property null|string $resumo_cv
 * @property null|string $profissao_cargo_funcao_1
 * @property null|string $profissao_cargo_funcao_2
 * @property Time|null $data_edicao
 * @property string $nivel_acesso
 * @property null|string $observacoes
 * @property UploadedFile|null $arquivo_curriculo
 * @property UploadedFile|null $arquivo_laudo_medico
 * @property string $status
 * @property int|null $status_aceite
 * @property Time|null $data_hora_aceite
 * @property int|null $spa
 * @property int|null $consentimento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoUsuarioEntity extends Entity implements AuthEntityInterface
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
        'rg_orgao_emissor' => '?string',
        'rg_data_emissao' => '?datetime',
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
        'email' => '?string',
        'senha' => '?string',
        'token' => 'string',
        'data_inscricao' => '?datetime',
        'fonte_contratacao' => '?string',
        'resumo_cv' => '?string',
        'profissao_cargo_funcao_1' => '?string',
        'profissao_cargo_funcao_2' => '?string',
        'data_edicao' => '?datetime',
        'nivel_acesso' => 'string',
        'observacoes' => '?string',
        'arquivo_curriculo' => '?file-old[imagens.usuarios]',
        'arquivo_laudo_medico' => '?file-old[imagens.usuarios]',
        'status' => 'string',
        'status_aceite' => '?int-bool',
        'data_hora_aceite' => '?datetime',
        'spa' => '?int-bool',
        'consentimento' => '?int-bool',
    ];

    public function model(): RecrutamentoUsuarioModel
    {
        return new RecrutamentoUsuarioModel;
    }

    public function setSenha(string $value): void
    {
        $this->attributes['senha'] = Auth::encryptPassword($value);
    }
}
