<?php

namespace App\Models;

use App\Entities\RequisicaoDePessoalEntity;
use CodeIgniter\Model;

/**
 * @method RequisicaoDePessoalEntity|array|null|object find($id = null)
 * @method RequisicaoDePessoalEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RequisicaoDePessoalEntity|array|null|object first()
 */
class RequisicaoDePessoalModel extends Model
{
    protected $table            = 'requisicoes_pessoal';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RequisicaoDePessoalEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'numero',
        'data_abertura',
        'data_fechamento',
        'data_solicitacao_exame',
        'data_suspensao',
        'data_cancelamento',
        'data_processo_seletivo',
        'dias_ativos',
        'requisicao_confidencial',
        'tipo_vaga',
        'selecionador',
        'spa',
        'requisitante_interno',
        'requisitante_externo',
        'numero_contrato',
        'centro_custo',
        'regime_contratacao',
        'id_depto',
        'id_area',
        'id_setor',
        'id_cargo',
        'id_funcao',
        'cargo_funcao_alternativo',
        'cargo_externo',
        'funcao_externa',
        'numero_vagas',
        'vagas_deficiente',
        'justificativa_contratacao',
        'colaborador_substituto',
        'possui_indicacao',
        'colaboradores_indicados',
        'indicador_responsavel',
        'aprovado_por',
        'data_aprovacao',
        'remuneracao_mensal',
        'horario_trabalho',
        'previsao_inicio',
        'vale_transporte',
        'valor_vale_transporte',
        'vale_alimentacao',
        'valor_vale_alimentacao',
        'vale_refeicao',
        'valor_vale_refeicao',
        'assistencia_medica',
        'valor_assistencia_medica',
        'plano_odontologico',
        'valor_plano_odontologico',
        'cesta_basica',
        'valor_cesta_basica',
        'participacao_resultados',
        'valor_participacao_resultados',
        'local_trabalho',
        'municipio',
        'exame_clinico',
        'audiometria',
        'laudo_cotas',
        'exame_outros',
        'perfil_geral',
        'competencias_tecnicas',
        'competencias_comportamentais',
        'atividades_associadas',
        'observacoes',
        'observacoes_selecionador',
        'observacoes_gerais',
        'estagio',
        'status',
        'descricao_pendencias',
        'data_nascimento',
        'nome_mae',
        'nome_pai',
        'rg',
        'rg_data_emissao',
        'rg_orgao_emissor',
        'cpf',
        'pis',
        'departamento_informacoes',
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
        'numero' => ['required', 'max_length[255]'],
        'data_abertura' => ['required', 'valid_date'],
        'data_fechamento' => ['valid_date'],
        'data_solicitacao_exame' => ['valid_date'],
        'data_suspensao' => ['valid_date'],
        'data_cancelamento' => ['valid_date'],
        'data_processo_seletivo' => ['valid_date'],
        'dias_ativos' => ['integer', 'max_length[11]'],
        'requisicao_confidencial' => ['required', 'integer', 'max_length[1]'],
        'tipo_vaga' => ['required', 'exact_length[1]'],
        'selecionador' => ['max_length[255]'],
        'spa' => ['integer', 'max_length[6]'],
        'requisitante_interno' => ['integer', 'max_length[11]'],
        'requisitante_externo' => ['max_length[255]'],
        'numero_contrato' => ['max_length[255]'],
        'centro_custo' => ['max_length[255]'],
        'regime_contratacao' => ['required', 'integer', 'max_length[1]'],
        'id_depto' => ['is_natural_no_zero', 'max_length[11]'],
        'id_area' => ['is_natural_no_zero', 'max_length[11]'],
        'id_setor' => ['is_natural_no_zero', 'max_length[11]'],
        'id_cargo' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
        'cargo_funcao_alternativo' => ['max_length[255]'],
        'cargo_externo' => ['max_length[255]'],
        'funcao_externa' => ['max_length[255]'],
        'numero_vagas' => ['required', 'integer', 'max_length[11]'],
        'vagas_deficiente' => ['integer', 'max_length[1]'],
        'justificativa_contratacao' => ['required', 'exact_length[1]'],
        'colaborador_substituto' => [],
        'possui_indicacao' => ['integer', 'max_length[1]'],
        'colaboradores_indicados' => [],
        'indicador_responsavel' => ['max_length[255]'],
        'aprovado_por' => ['max_length[255]'],
        'data_aprovacao' => ['valid_date'],
        'remuneracao_mensal' => ['decimal', 'max_length[10]'],
        'horario_trabalho' => [],
        'previsao_inicio' => ['valid_date'],
        'vale_transporte' => ['integer', 'max_length[1]'],
        'valor_vale_transporte' => ['decimal', 'max_length[7]'],
        'vale_alimentacao' => ['integer', 'max_length[1]'],
        'valor_vale_alimentacao' => ['decimal', 'max_length[7]'],
        'vale_refeicao' => ['integer', 'max_length[1]'],
        'valor_vale_refeicao' => ['decimal', 'max_length[7]'],
        'assistencia_medica' => ['integer', 'max_length[1]'],
        'valor_assistencia_medica' => ['decimal', 'max_length[7]'],
        'plano_odontologico' => ['integer', 'max_length[1]'],
        'valor_plano_odontologico' => ['decimal', 'max_length[7]'],
        'cesta_basica' => ['integer', 'max_length[1]'],
        'valor_cesta_basica' => ['decimal', 'max_length[7]'],
        'participacao_resultados' => ['integer', 'max_length[1]'],
        'valor_participacao_resultados' => ['decimal', 'max_length[7]'],
        'local_trabalho' => ['max_length[255]'],
        'municipio' => ['max_length[30]'],
        'exame_clinico' => ['integer', 'max_length[1]'],
        'audiometria' => ['integer', 'max_length[1]'],
        'laudo_cotas' => ['integer', 'max_length[1]'],
        'exame_outros' => ['max_length[255]'],
        'perfil_geral' => [],
        'competencias_tecnicas' => [],
        'competencias_comportamentais' => [],
        'atividades_associadas' => [],
        'observacoes' => [],
        'observacoes_selecionador' => [],
        'observacoes_gerais' => [],
        'estagio' => ['required', 'integer', 'max_length[2]'],
        'status' => ['required', 'exact_length[1]'],
        'descricao_pendencias' => ['max_length[255]'],
        'data_nascimento' => ['valid_date'],
        'nome_mae' => ['string', 'max_length[255]'],
        'nome_pai' => ['string', 'max_length[255]'],
        'rg' => ['max_length[14]'],
        'rg_data_emissao' => ['valid_date'],
        'rg_orgao_emissor' => ['max_length[100]'],
        'cpf' => ['max_length[14]'],
        'pis' => ['max_length[14]'],
        'departamento_informacoes' => [],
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
