<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Auth;
use App\Models\EmpresaAreaModel;
use App\Models\EmpresaCargoModel;
use App\Models\EmpresaDepartamentoModel;
use App\Models\EmpresaFuncaoModel;
use App\Models\EmpresaSetorModel;
use App\Libraries\Entity;
use App\Models\UsuarioModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property string $tipo
 * @property string $url
 * @property Time|null $data_nascimento
 * @property null|string $sexo
 * @property null|string $depto
 * @property null|string $area
 * @property null|string $setor
 * @property null|string $cargo
 * @property null|string $funcao
 * @property null|string $nome_departamento
 * @property null|string $nome_area
 * @property null|string $nome_setor
 * @property null|string $nome_cargo
 * @property null|string $nome_funcao
 * @property null|string $municipio
 * @property null|string $local_trabalho
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int|null $id_cargo
 * @property int|null $id_funcao
 * @property UploadedFile $foto
 * @property UploadedFile|null $foto_descricao
 * @property null|string $cabecalho
 * @property UploadedFile $imagem_inicial
 * @property int $tipo_tela_inicial
 * @property null|string $pagina_inicial
 * @property int|null $recolher_menu
 * @property UploadedFile|null $imagem_fundo
 * @property UploadedFile|null $video_fundo
 * @property UploadedFile|null $assinatura_digital
 * @property int|null $tipo_vinculo
 * @property null|string $rg
 * @property null|string $cpf
 * @property null|string $cnpj
 * @property null|string $pis
 * @property null|string $razao_social
 * @property null|string $nome_fantasia
 * @property null|string $nome_mae
 * @property null|string $nome_pai
 * @property null|string $endereco
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property int|null $id_cidade
 * @property int|null $id_estado
 * @property null|string $cep
 * @property null|string $telefone
 * @property string $email
 * @property string $senha
 * @property null|string $nova_senha
 * @property string $token
 * @property Time|null $email_verificado_em
 * @property null|string $email_anterior
 * @property null|string $endereco_ip1
 * @property null|string $endereco_ip2
 * @property null|string $geolocalizacao_1
 * @property null|string $geolocalizacao_2
 * @property null|string $matricula
 * @property null|string $codigo_pj
 * @property null|string $contrato
 * @property null|string $centro_custo
 * @property null|string $nome_banco
 * @property null|string $agencia_bancaria
 * @property null|string $conta_bancaria
 * @property null|string $tipo_conta_bancaria
 * @property null|string $operacao_conta_bancaria
 * @property null|string $pessoa_conta_bancaria
 * @property null|string $nome_cartao
 * @property null|string $valor_vt
 * @property Time $data_cadastro
 * @property Time|null $data_editado
 * @property Time|null $data_admissao
 * @property Time|null $data_demissao
 * @property int|null $tipo_demissao
 * @property null|string $observacoes_demissao
 * @property int $nivel_acesso
 * @property array|null $hash_acesso
 * @property null|string $hash_acesso_original
 * @property int|null $max_colaboradores
 * @property null|string $observacoes_historico
 * @property null|string $observacoes_avaliacao_exp
 * @property int|null $status
 * @property int|null $ativo
 * @property int|null $possui_apontamento_horas
 * @property int|null $faz_somente_apontamento
 * @property Time|null $saldo_apontamentos
 * @property null|string $flag_ultimo_apontamento
 * @property Time|null $data_hora_ultimo_apontamento
 * @property int|null $visualizacao_pilula_conhecimento
 * @property int|null $visualizacao_rodape
 * @property null|string $banco_horas_icom
 * @property null|string $banco_horas_icom_2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property Time|null $deleted_at
 * @property-read EmpresaAreaEntity|array|null $area_entity
 * @property-read EmpresaCargoEntity|array|null $cargo_entity
 * @property-read EmpresaDepartamentoEntity|array|null $departamento_entity
 * @property-read EmpresaFuncaoEntity|array|null $funcao_entity
 * @property-read EmpresaSetorEntity|array|null $setor_entity
 */
class UsuarioEntity extends Entity implements AuthEntityInterface
{
    use UsuarioEmpresaTrait;

    protected $datamap = [
        'nome_area' => 'area',
        'nome_cargo' => 'cargo',
        'nome_departamento' => 'depto',
        'nome_funcao' => 'funcao',
        'nome_setor' => 'setor',
    ];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => '?int',
        'nome' => 'string',
        'tipo' => 'string',
        'url' => 'string',
        'data_nascimento' => '?datetime',
        'sexo' => '?string',
        'depto' => '?string',
        'area' => '?string',
        'setor' => '?string',
        'cargo' => '?string',
        'funcao' => '?string',
        'municipio' => '?string',
        'local_trabalho' => '?string',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'id_cargo' => '?int',
        'id_funcao' => '?int',
        'foto' => 'file-old[imagens.usuarios]',
        'foto_descricao' => '?file-old[imagens.usuarios]',
        'cabecalho' => '?string',
        'imagem_inicial' => 'file-old[imagens.usuarios]',
        'tipo_tela_inicial' => 'int',
        'pagina_inicial' => '?string',
        'recolher_menu' => '?int-bool',
        'imagem_fundo' => '?file-old[imagens.usuarios]',
        'video_fundo' => '?file-old[imagens.usuarios]',
        'assinatura_digital' => '?file-old[imagens.usuarios]',
        'tipo_vinculo' => '?int',
        'rg' => '?string',
        'cpf' => '?string',
        'cnpj' => '?string',
        'pis' => '?string',
        'razao_social' => '?string',
        'nome_fantasia' => '?string',
        'nome_mae' => '?string',
        'nome_pai' => '?string',
        'endereco' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'id_cidade' => '?int',
        'id_estado' => '?int',
        'cep' => '?string',
        'telefone' => '?string',
        'email' => 'string',
        'senha' => 'string',
        'nova_senha' => '?string',
        'token' => 'string',
        'email_verificado_em' => '?timestamp',
        'email_anterior' => '?string',
        'endereco_ip1' => '?string',
        'endereco_ip2' => '?string',
        'geolocalizacao_1' => '?string',
        'geolocalizacao_2' => '?string',
        'matricula' => '?string',
        'codigo_pj' => '?string',
        'contrato' => '?string',
        'centro_custo' => '?string',
        'nome_banco' => '?string',
        'agencia_bancaria' => '?string',
        'conta_bancaria' => '?string',
        'tipo_conta_bancaria' => '?string',
        'operacao_conta_bancaria' => '?string',
        'pessoa_conta_bancaria' => '?string',
        'nome_cartao' => '?string',
        'valor_vt' => '?string',
        'data_cadastro' => 'datetime',
        'data_editado' => '?datetime',
        'data_admissao' => '?datetime',
        'data_demissao' => '?datetime',
        'tipo_demissao' => '?int',
        'observacoes_demissao' => '?string',
        'nivel_acesso' => 'int',
        'hash_acesso' => '?json-array',
        'hash_acesso_original' => '?string',
        'max_colaboradores' => '?int',
        'observacoes_historico' => '?string',
        'observacoes_avaliacao_exp' => '?string',
        'status' => '?int',
        'ativo' => '?int-bool',
        'possui_apontamento_horas' => '?int-bool',
        'faz_somente_apontamento' => '?int-bool',
        'saldo_apontamentos' => '?datetime',
        'flag_ultimo_apontamento' => '?string',
        'data_hora_ultimo_apontamento' => '?datetime',
        'visualizacao_pilula_conhecimento' => '?int-bool',
        'visualizacao_rodape' => '?int-bool',
        'banco_horas_icom' => '?string',
        'banco_horas_icom_2' => '?string',
    ];

    public function model(): UsuarioModel
    {
        return new UsuarioModel;
    }

    public function setSenha(string $value): void
    {
        $this->attributes['senha'] = Auth::encryptPassword($value);
    }

    /**
     * @return EmpresaAreaEntity|array|null
     * @todo Renomear campo "area" para "nome_area"
     */
    public function getAreaEntity(): EmpresaAreaEntity|array|null
    {
        return $this->id_area ? (new EmpresaAreaModel)->find($this->id_area) : null;
    }

    /**
     * @return EmpresaCargoEntity|array|null
     * @todo Renomear campo "cargo" para "nome_cargo"
     */
    public function getCargoEntity(): EmpresaCargoEntity|array|null
    {
        return $this->id_cargo ? (new EmpresaCargoModel)->find($this->id_cargo) : null;
    }

    /**
     * @return EmpresaDepartamentoEntity|array|null
     * @todo Renomear campo "depto" para "nome_departamento"
     */
    public function getDepartamentoEntity(): EmpresaDepartamentoEntity|array|null
    {
        return $this->id_depto ? (new EmpresaDepartamentoModel)->find($this->id_depto) : null;
    }

    /**
     * @return EmpresaFuncaoEntity|array|null
     * @todo Renomear campo "funcao" para "nome_funcao"
     */
    public function getFuncaoEntity(): EmpresaFuncaoEntity|array|null
    {
        return $this->id_funcao ? (new EmpresaFuncaoModel)->find($this->id_funcao) : null;
    }

    /**
     * @return EmpresaSetorEntity|array|null
     * @todo Renomear campo "setor" para "nome_setor"
     */
    public function getSetorEntity(): EmpresaSetorEntity|array|null
    {
        return $this->id_setor ? (new EmpresaSetorModel)->find($this->id_setor) : null;
    }
}
