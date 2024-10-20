<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\CandidatoEntity;
use App\Entities\UsuarioEntity;
use JetBrains\PhpStorm\ExpectedValues;

/**
 * @method CandidatoEntity|array|null|object find($id = null)
 * @method CandidatoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method CandidatoEntity|array|null|object first()
 */
class CandidatoModel extends AuthModel implements AuthModelInterface
{
    use UploadTrait;

    protected $table            = 'candidatos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = CandidatoEntity::class;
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
        'data_edicao',
        'nivel_acesso',
        'url',
        'arquivo_curriculo',
        'status',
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
        'email' => ['required', 'max_length[255]'],
        'senha' => ['required', 'max_length[32]'],
        'token' => ['required', 'max_length[255]'],
        'data_inscricao' => ['valid_date'],
        'fonte_contratacao' => ['max_length[30]'],
        'data_edicao' => ['valid_date'],
        'nivel_acesso' => ['required', 'exact_length[1]'],
        'url' => ['max_length[255]'],
        'arquivo_curriculo' => ['max_length[255]'],
        'status' => ['required', 'exact_length[1]'],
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

    public function getByCredentials(?string $email = null, ?string $password = null): CandidatoEntity|array|null
    {
        return $this->setTable('candidatos a')
            ->select('a.*, b.id AS id_empresa, b.url, b.cabecalho', false)
            ->select("'candidato_externo' AS tipo", false)
            ->select('NULL AS nivel_acesso', false)
            ->select('NULL AS hash_acesso', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where(['a.email' => $email, 'a.senha' => $password])
            ->first();
    }

    public function getBySession(): CandidatoEntity|array|null
    {
        if (session('tipo') !== 'candidato_externo') {
            return null;
        }
        return $this->where('id', session('id'))->first();
    }

    public function getCompany(#[ExpectedValues([CandidatoEntity::class])] AuthEntityInterface $authEntity): UsuarioEntity|array|null
    {
        if (!is_a($authEntity, CandidatoEntity::class)) {
            return null;
        }
        return parent::company($authEntity);
    }
}
