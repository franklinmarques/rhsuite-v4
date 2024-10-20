<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\RecrutamentoUsuarioEntity;
use App\Entities\UsuarioEntity;
use JetBrains\PhpStorm\ExpectedValues;

/**
 * @method RecrutamentoUsuarioEntity|array|null|object find($id = null)
 * @method RecrutamentoUsuarioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoUsuarioEntity|array|null|object first()
 */
class RecrutamentoUsuarioModel extends AuthModel implements AuthModelInterface
{
    use UploadTrait;

    protected $table            = 'recrutamento_usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoUsuarioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'data_nascimento',
        'sexo',
        'estado_civil',
        'nome_mae',
        'nome_pai',
        'cpf',
        'rg',
        'rg_orgao_emissor',
        'rg_data_emissao',
        'pis',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'escolaridade',
        'deficiencia',
        'foto',
        'telefone',
        'email',
        'senha',
        'token',
        'data_inscricao',
        'fonte_contratacao',
        'resumo_cv',
        'profissao_cargo_funcao_1',
        'profissao_cargo_funcao_2',
        'data_edicao',
        'nivel_acesso',
        'observacoes',
        'arquivo_curriculo',
        'arquivo_laudo_medico',
        'status',
        'status_aceite',
        'data_hora_aceite',
        'spa',
        'consentimento',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'data_nascimento' => ['valid_date'],
        'sexo' => ['in_list[]'],
        'estado_civil' => ['integer', 'max_length[11]'],
        'nome_mae' => ['string', 'max_length[255]'],
        'nome_pai' => ['string', 'max_length[255]'],
        'cpf' => ['max_length[14]'],
        'rg' => ['max_length[13]'],
        'rg_orgao_emissor' => ['max_length[30]'],
        'rg_data_emissao' => ['valid_date'],
        'pis' => ['max_length[14]'],
        'logradouro' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'complemento' => ['max_length[255]'],
        'bairro' => ['max_length[50]'],
        'cidade' => ['integer', 'max_length[11]'],
        'estado' => ['integer', 'max_length[2]'],
        'cep' => ['max_length[9]'],
        'escolaridade' => ['integer', 'max_length[11]'],
        'deficiencia' => ['integer', 'max_length[11]'],
        'foto' => ['max_length[255]'],
        'telefone' => ['required', 'max_length[255]'],
        'email' => ['max_length[255]'],
        'senha' => ['max_length[32]'],
        'token' => ['required', 'max_length[255]'],
        'data_inscricao' => ['valid_date'],
        'fonte_contratacao' => ['max_length[30]'],
        'resumo_cv' => [],
        'profissao_cargo_funcao_1' => ['max_length[255]'],
        'profissao_cargo_funcao_2' => ['max_length[255]'],
        'data_edicao' => ['valid_date'],
        'nivel_acesso' => ['required', 'exact_length[1]'],
        'observacoes' => [],
        'arquivo_curriculo' => ['max_length[255]'],
        'arquivo_laudo_medico' => ['max_length[255]'],
        'status' => ['required', 'exact_length[1]'],
        'status_aceite' => ['integer', 'max_length[1]'],
        'data_hora_aceite' => ['valid_date'],
        'spa' => ['integer', 'max_length[1]'],
        'consentimento' => ['integer', 'max_length[1]'],
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getByCredentials(?string $email = null, ?string $password = null): RecrutamentoUsuarioEntity|array|null
    {
        return $this->setTable('recrutamento_usuarios a')
            ->select('a.*, b.url, b.cabecalho', false)
            ->select("IF(a.nivel_acesso = 'E', 'candidato_externo', 'candidato') AS tipo", false)
            ->select('NULL AS hash_acesso', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where(['a.email' => $email, 'a.senha' => $password])
            ->first();
    }

    public function getBySession(): RecrutamentoUsuarioEntity|array|null
    {
        if (session('tipo') !== (session('nivel') === 'E' ? 'candidato_externo' : 'candidato')) {
            return null;
        }
        return $this->where('id', session('id'))->first();
    }

    public function getCompany(#[ExpectedValues([RecrutamentoUsuarioEntity::class])] AuthEntityInterface $authEntity): UsuarioEntity|array|null
    {
        if (!is_a($authEntity, RecrutamentoUsuarioEntity::class)) {
            return null;
        }
        return parent::company($authEntity);
    }
}
