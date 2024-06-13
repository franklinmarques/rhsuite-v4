<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\UsuarioEntity;
use JetBrains\PhpStorm\ExpectedValues;

/**
 * @method UsuarioEntity|array|null|object find($id = null)
 * @method UsuarioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioEntity|array|null|object first()
 */
class UsuarioModel extends AuthModel implements AuthModelInterface
{
    use UploadTrait;

    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = UsuarioEntity::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_empresa',
        'nome',
        'tipo',
        'url',
        'data_nascimento',
        'sexo',
        'depto',
        'area',
        'setor',
        'cargo',
        'funcao',
        'municipio',
        'local_trabalho',
        'id_depto',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'foto',
        'foto_descricao',
        'cabecalho',
        'imagem_inicial',
        'tipo_tela_inicial',
        'pagina_inicial',
        'recolher_menu',
        'imagem_fundo',
        'video_fundo',
        'assinatura_digital',
        'tipo_vinculo',
        'rg',
        'cpf',
        'cnpj',
        'pis',
        'razao_social',
        'nome_fantasia',
        'nome_mae',
        'nome_pai',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'id_cidade',
        'id_estado',
        'cep',
        'telefone',
        'email',
        'senha',
        'nova_senha',
        'token',
        'email_verificado_em',
        'email_anterior',
        'endereco_ip1',
        'endereco_ip2',
        'geolocalizacao_1',
        'geolocalizacao_2',
        'matricula',
        'codigo_pj',
        'contrato',
        'centro_custo',
        'nome_banco',
        'agencia_bancaria',
        'conta_bancaria',
        'tipo_conta_bancaria',
        'operacao_conta_bancaria',
        'pessoa_conta_bancaria',
        'nome_cartao',
        'valor_vt',
        'data_cadastro',
        'data_editado',
        'data_admissao',
        'data_demissao',
        'tipo_demissao',
        'observacoes_demissao',
        'nivel_acesso',
        'hash_acesso',
        'hash_acesso_original',
        'max_colaboradores',
        'observacoes_historico',
        'observacoes_avaliacao_exp',
        'status',
        'ativo',
        'possui_apontamento_horas',
        'faz_somente_apontamento',
        'saldo_apontamentos',
        'flag_ultimo_apontamento',
        'data_hora_ultimo_apontamento',
        'visualizacao_pilula_conhecimento',
        'visualizacao_rodape',
        'banco_horas_icom',
        'banco_horas_icom_2',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_empresa' => ['is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'tipo' => ['required', 'max_length[20]'],
        'url' => ['required', 'max_length[255]'],
        'data_nascimento' => ['valid_date'],
        'sexo' => ['in_list[]'],
        'depto' => ['max_length[255]'],
        'area' => ['max_length[255]'],
        'setor' => ['max_length[255]'],
        'cargo' => ['max_length[255]'],
        'funcao' => ['max_length[255]'],
        'municipio' => ['max_length[255]'],
        'local_trabalho' => ['max_length[255]'],
        'id_depto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'id_cargo' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
//        'foto' => ['ext_in[foto,jpeg,jpg,png]'],
        'foto_descricao' => ['max_length[255]', 'is_image[foto_descricao]', 'ext_in[foto_descricao,jpeg,jpg,png]'],
        'cabecalho' => [],
        'imagem_inicial' => ['required'],
        'tipo_tela_inicial' => ['required', 'integer', 'max_length[1]'],
        'pagina_inicial' => ['max_length[255]'],
        'recolher_menu' => ['integer', 'max_length[1]'],
        'imagem_fundo' => [],
        'video_fundo' => [],
        'assinatura_digital' => [],
        'tipo_vinculo' => ['integer', 'max_length[1]'],
        'rg' => ['max_length[13]'],
        'cpf' => ['max_length[14]'],
        'cnpj' => ['max_length[18]'],
        'pis' => ['max_length[14]'],
        'razao_social' => ['max_length[255]'],
        'nome_fantasia' => ['string', 'max_length[255]'],
        'nome_mae' => ['string', 'max_length[255]'],
        'nome_pai' => ['string', 'max_length[255]'],
        'endereco' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'complemento' => ['max_length[255]'],
        'bairro' => ['max_length[255]'],
        'id_cidade' => ['is_natural_no_zero', 'max_length[11]'],
        'id_estado' => ['is_natural_no_zero', 'max_length[11]'],
        'cep' => ['max_length[9]'],
        'telefone' => ['max_length[255]'],
        'email' => ['required', 'max_length[255]'],
        'senha' => ['required', 'max_length[32]'],
        'nova_senha' => ['max_length[255]'],
        'token' => ['required', 'max_length[255]'],
        'email_verificado_em' => ['valid_date'],
        'email_anterior' => ['max_length[255]'],
        'endereco_ip1' => ['max_length[255]'],
        'endereco_ip2' => ['max_length[255]'],
        'geolocalizacao_1' => ['max_length[30]'],
        'geolocalizacao_2' => ['max_length[30]'],
        'matricula' => ['max_length[255]'],
        'codigo_pj' => ['max_length[10]'],
        'contrato' => ['max_length[255]'],
        'centro_custo' => ['max_length[255]'],
        'nome_banco' => ['string', 'max_length[255]'],
        'agencia_bancaria' => ['max_length[255]'],
        'conta_bancaria' => ['max_length[255]'],
        'tipo_conta_bancaria' => ['exact_length[1]'],
        'operacao_conta_bancaria' => ['max_length[200]'],
        'pessoa_conta_bancaria' => ['exact_length[1]'],
        'nome_cartao' => ['string', 'max_length[200]'],
        'valor_vt' => ['max_length[200]'],
        'data_cadastro' => ['required', 'valid_date'],
        'data_editado' => ['valid_date'],
        'data_admissao' => ['valid_date'],
        'data_demissao' => ['valid_date'],
        'tipo_demissao' => ['integer', 'max_length[11]'],
        'observacoes_demissao' => [],
        'nivel_acesso' => ['required', 'integer', 'max_length[11]'],
        'hash_acesso' => [],
        'hash_acesso_original' => [],
        'max_colaboradores' => ['integer', 'max_length[11]'],
        'observacoes_historico' => [],
        'observacoes_avaliacao_exp' => [],
        'status' => ['integer', 'max_length[2]'],
        'ativo' => ['integer', 'max_length[1]'],
        'possui_apontamento_horas' => ['integer', 'max_length[1]'],
        'faz_somente_apontamento' => ['integer', 'max_length[1]'],
        'saldo_apontamentos' => [],
        'flag_ultimo_apontamento' => ['exact_length[1]'],
        'data_hora_ultimo_apontamento' => ['valid_date'],
        'visualizacao_pilula_conhecimento' => ['integer', 'max_length[1]'],
        'visualizacao_rodape' => ['integer', 'max_length[1]'],
        'banco_horas_icom' => ['max_length[10]'],
        'banco_horas_icom_2' => ['max_length[10]'],
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    public function getByCredentials(?string $email = null, ?string $password = null): UsuarioEntity|array|null
    {
        return $this->where(['email' => $email, 'senha' => $password])->first();
    }

    public function getBySession(): UsuarioEntity|array|null
    {
        return $this->where(['id' => session('id'), 'tipo' => session('tipo')])->first();
    }

    public function getCompany(#[ExpectedValues([UsuarioEntity::class])] AuthEntityInterface $authEntity): UsuarioEntity|array|null
    {
        if (!is_a($authEntity, UsuarioEntity::class)) {
            return null;
        }
        return match ($authEntity->tipo) {
            'administrador', 'empresa' => $authEntity,
            default => $this->find($authEntity->id_empresa),
        };
    }
}
