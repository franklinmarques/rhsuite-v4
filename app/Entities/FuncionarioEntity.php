<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_usuario
 * @property string $nome
 * @property Time|null $data_nascimento
 * @property null|string $sexo
 * @property UploadedFile $foto
 * @property UploadedFile|null $assinatura_digital
 * @property null|string $nome_mae
 * @property null|string $nome_pai
 * @property null|string $endereco
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property int|null $id_cidade
 * @property int|null $id_estado
 * @property null|string $cep
 * @property null|string $telefones
 * @property null|string $endereco_ip1
 * @property null|string $endereco_ip2
 * @property null|string $geolocalizacao_1
 * @property null|string $geolocalizacao_2
 * @property null|string $municipio_trabalho
 * @property null|string $local_trabalho
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int|null $id_cargo
 * @property int|null $id_funcao
 * @property int|null $tipo_vinculo
 * @property null|string $rg
 * @property null|string $cpf
 * @property null|string $pis
 * @property null|string $cnpj
 * @property null|string $razao_social_cnpj
 * @property null|string $nome_fantasia_cnpj
 * @property null|string $codigo_pj
 * @property null|string $matricula
 * @property null|string $contrato
 * @property null|string $centro_custo
 * @property null|string $nome_banco
 * @property null|string $agencia_bancaria
 * @property null|string $conta_bancaria
 * @property null|string $tipo_conta_bancaria
 * @property null|string $operacao_conta_bancaria
 * @property null|string $pessoa_conta_bancaria
 * @property null|string $nome_cartao_vt
 * @property null|string $valor_vt
 * @property Time|null $data_admissao
 * @property Time|null $data_demissao
 * @property int|null $tipo_demissao
 * @property null|string $observacoes_demissao
 * @property int $nivel_acesso
 * @property null|string $hash_acesso
 * @property null|string $observacoes_historico
 * @property int|null $status
 * @property null|string $pagina_inicial
 * @property int|null $recolher_menu
 * @property int|null $possui_apontamento_horas
 * @property int|null $faz_somente_apontamento
 * @property null|string $banco_horas_icom
 * @property null|string $banco_horas_icom_2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property Time|null $deleted_at
 */
class FuncionarioEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id_usuario' => 'int',
        'nome' => 'string',
        'data_nascimento' => '?datetime',
        'sexo' => '?string',
        'foto' => 'file-old[imagens.usuarios]',
        'assinatura_digital' => '?file-old[imagens.usuarios]',
        'nome_mae' => '?string',
        'nome_pai' => '?string',
        'endereco' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'id_cidade' => '?int',
        'id_estado' => '?int',
        'cep' => '?string',
        'telefones' => '?string',
        'endereco_ip1' => '?string',
        'endereco_ip2' => '?string',
        'geolocalizacao_1' => '?string',
        'geolocalizacao_2' => '?string',
        'municipio_trabalho' => '?string',
        'local_trabalho' => '?string',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'id_cargo' => '?int',
        'id_funcao' => '?int',
        'tipo_vinculo' => '?int',
        'rg' => '?string',
        'cpf' => '?string',
        'pis' => '?string',
        'cnpj' => '?string',
        'razao_social_cnpj' => '?string',
        'nome_fantasia_cnpj' => '?string',
        'codigo_pj' => '?string',
        'matricula' => '?string',
        'contrato' => '?string',
        'centro_custo' => '?string',
        'nome_banco' => '?string',
        'agencia_bancaria' => '?string',
        'conta_bancaria' => '?string',
        'tipo_conta_bancaria' => '?string',
        'operacao_conta_bancaria' => '?string',
        'pessoa_conta_bancaria' => '?string',
        'nome_cartao_vt' => '?string',
        'valor_vt' => '?string',
        'data_admissao' => '?datetime',
        'data_demissao' => '?datetime',
        'tipo_demissao' => '?int',
        'observacoes_demissao' => '?string',
        'nivel_acesso' => 'int',
        'hash_acesso' => '?string',
        'observacoes_historico' => '?string',
        'status' => '?int',
        'pagina_inicial' => '?string',
        'recolher_menu' => '?int-bool',
        'possui_apontamento_horas' => '?int-bool',
        'faz_somente_apontamento' => '?int-bool',
        'banco_horas_icom' => '?string',
        'banco_horas_icom_2' => '?string',
    ];
}
