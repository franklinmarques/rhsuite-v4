<?php

namespace App\Models;

use App\Entities\FuncionarioEntity;
use CodeIgniter\Model;

/**
 * @method FuncionarioEntity|array|null|object find($id = null)
 * @method FuncionarioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FuncionarioEntity|array|null|object first()
 */
class FuncionarioModel extends Model
{
    use UploadTrait;

    protected $table            = 'funcionarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FuncionarioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'nome',
        'data_nascimento',
        'sexo',
        'foto',
        'assinatura_digital',
        'nome_mae',
        'nome_pai',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'id_cidade',
        'id_estado',
        'cep',
        'telefones',
        'endereco_ip1',
        'endereco_ip2',
        'geolocalizacao_1',
        'geolocalizacao_2',
        'municipio_trabalho',
        'local_trabalho',
        'id_depto',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'tipo_vinculo',
        'rg',
        'cpf',
        'pis',
        'cnpj',
        'razao_social_cnpj',
        'nome_fantasia_cnpj',
        'codigo_pj',
        'matricula',
        'contrato',
        'centro_custo',
        'nome_banco',
        'agencia_bancaria',
        'conta_bancaria',
        'tipo_conta_bancaria',
        'operacao_conta_bancaria',
        'pessoa_conta_bancaria',
        'nome_cartao_vt',
        'valor_vt',
        'data_admissao',
        'data_demissao',
        'tipo_demissao',
        'observacoes_demissao',
        'nivel_acesso',
        'hash_acesso',
        'observacoes_historico',
        'status',
        'pagina_inicial',
        'recolher_menu',
        'possui_apontamento_horas',
        'faz_somente_apontamento',
        'banco_horas_icom',
        'banco_horas_icom_2',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'data_nascimento' => ['valid_date'],
        'sexo' => ['in_list[]'],
        'foto' => ['required', 'max_length[255]'],
        'assinatura_digital' => [],
        'nome_mae' => ['string', 'max_length[255]'],
        'nome_pai' => ['string', 'max_length[255]'],
        'endereco' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'complemento' => ['max_length[255]'],
        'bairro' => ['max_length[255]'],
        'id_cidade' => ['is_natural_no_zero', 'max_length[11]'],
        'id_estado' => ['is_natural_no_zero', 'max_length[11]'],
        'cep' => ['max_length[9]'],
        'telefones' => ['max_length[255]'],
        'endereco_ip1' => ['max_length[255]'],
        'endereco_ip2' => ['max_length[255]'],
        'geolocalizacao_1' => ['max_length[30]'],
        'geolocalizacao_2' => ['max_length[30]'],
        'municipio_trabalho' => ['max_length[255]'],
        'local_trabalho' => ['max_length[255]'],
        'id_depto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'id_cargo' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
        'tipo_vinculo' => ['integer', 'max_length[1]'],
        'rg' => ['max_length[13]'],
        'cpf' => ['max_length[14]'],
        'pis' => ['max_length[14]'],
        'cnpj' => ['max_length[18]'],
        'razao_social_cnpj' => ['max_length[255]'],
        'nome_fantasia_cnpj' => ['string', 'max_length[255]'],
        'codigo_pj' => ['max_length[10]'],
        'matricula' => ['max_length[255]'],
        'contrato' => ['max_length[255]'],
        'centro_custo' => ['max_length[255]'],
        'nome_banco' => ['string', 'max_length[255]'],
        'agencia_bancaria' => ['max_length[255]'],
        'conta_bancaria' => ['max_length[255]'],
        'tipo_conta_bancaria' => ['exact_length[1]'],
        'operacao_conta_bancaria' => ['max_length[200]'],
        'pessoa_conta_bancaria' => ['exact_length[1]'],
        'nome_cartao_vt' => ['string', 'max_length[200]'],
        'valor_vt' => ['max_length[200]'],
        'data_admissao' => ['valid_date'],
        'data_demissao' => ['valid_date'],
        'tipo_demissao' => ['integer', 'max_length[11]'],
        'observacoes_demissao' => [],
        'nivel_acesso' => ['required', 'integer', 'max_length[11]'],
        'hash_acesso' => [],
        'observacoes_historico' => [],
        'status' => ['integer', 'max_length[2]'],
        'pagina_inicial' => ['max_length[255]'],
        'recolher_menu' => ['integer', 'max_length[1]'],
        'possui_apontamento_horas' => ['integer', 'max_length[1]'],
        'faz_somente_apontamento' => ['integer', 'max_length[1]'],
        'banco_horas_icom' => ['max_length[10]'],
        'banco_horas_icom_2' => ['max_length[10]'],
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
}
