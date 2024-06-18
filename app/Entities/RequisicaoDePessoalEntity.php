<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaCargoTrait;
use App\Entities\Relations\EmpresaFuncaoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Enums\GestaoDeVagaTipoVinculoEnum;
use App\Enums\RequisicaoDePessoalEstagioEnum;
use App\Enums\RequisicaoDePessoalJustificativaContratacaoEnum;
use App\Enums\RequisicaoDePessoalStatusEnum;
use App\Enums\RequisicaoDePessoalConfidencialEnum;
use App\Enums\RequisicaoDePessoalTipoVagaEnum;
use App\Models\RequisicaoDePessoalModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $numero
 * @property Time $data_abertura
 * @property Time|null $data_fechamento
 * @property Time|null $data_solicitacao_exame
 * @property Time|null $data_suspensao
 * @property Time|null $data_cancelamento
 * @property Time|null $data_processo_seletivo
 * @property int|null $dias_ativos
 * @property int $requisicao_confidencial
 * @property string $tipo_vaga
 * @property null|string $selecionador
 * @property int|null $spa
 * @property int|null $requisitante_interno
 * @property null|string $requisitante_externo
 * @property null|string $numero_contrato
 * @property null|string $centro_custo
 * @property int $regime_contratacao
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int|null $id_cargo
 * @property int|null $id_funcao
 * @property null|string $cargo_funcao_alternativo
 * @property null|string $cargo_externo
 * @property null|string $funcao_externa
 * @property int $numero_vagas
 * @property int|null $vagas_deficiente
 * @property string $justificativa_contratacao
 * @property null|string $colaborador_substituto
 * @property int|null $possui_indicacao
 * @property null|string $colaboradores_indicados
 * @property null|string $indicador_responsavel
 * @property null|string $aprovado_por
 * @property Time|null $data_aprovacao
 * @property float|null $remuneracao_mensal
 * @property null|string $horario_trabalho
 * @property Time|null $previsao_inicio
 * @property int|null $vale_transporte
 * @property float|null $valor_vale_transporte
 * @property int|null $vale_alimentacao
 * @property float|null $valor_vale_alimentacao
 * @property int|null $vale_refeicao
 * @property float|null $valor_vale_refeicao
 * @property int|null $assistencia_medica
 * @property float|null $valor_assistencia_medica
 * @property int|null $plano_odontologico
 * @property float|null $valor_plano_odontologico
 * @property int|null $cesta_basica
 * @property float|null $valor_cesta_basica
 * @property int|null $participacao_resultados
 * @property float|null $valor_participacao_resultados
 * @property null|string $local_trabalho
 * @property null|string $municipio
 * @property int|null $exame_clinico
 * @property int|null $audiometria
 * @property int|null $laudo_cotas
 * @property null|string $exame_outros
 * @property null|string $perfil_geral
 * @property null|string $competencias_tecnicas
 * @property null|string $competencias_comportamentais
 * @property null|string $atividades_associadas
 * @property null|string $observacoes
 * @property null|string $observacoes_selecionador
 * @property null|string $observacoes_gerais
 * @property int $estagio
 * @property string $status
 * @property null|string $descricao_pendencias
 * @property Time|null $data_nascimento
 * @property null|string $nome_mae
 * @property null|string $nome_pai
 * @property null|string $rg
 * @property Time|null $rg_data_emissao
 * @property null|string $rg_orgao_emissor
 * @property null|string $cpf
 * @property null|string $pis
 * @property null|string $departamento_informacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read RequisicaoDePessoalEntity|array|null $usuario_requisitante_interno
 */
class RequisicaoDePessoalEntity extends Entity
{
    use EmpresaCargoTrait, EmpresaFuncaoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'numero' => 'string',
        'data_abertura' => 'datetime',
        'data_fechamento' => '?datetime',
        'data_solicitacao_exame' => '?datetime',
        'data_suspensao' => '?datetime',
        'data_cancelamento' => '?datetime',
        'data_processo_seletivo' => '?datetime',
        'dias_ativos' => '?int',
        'requisicao_confidencial' => 'int-bool',
        'tipo_vaga' => 'string',
        'selecionador' => '?string',
        'spa' => '?int',
        'requisitante_interno' => '?int',
        'requisitante_externo' => '?string',
        'numero_contrato' => '?string',
        'centro_custo' => '?string',
        'regime_contratacao' => 'int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'id_cargo' => '?int',
        'id_funcao' => '?int',
        'cargo_funcao_alternativo' => '?string',
        'cargo_externo' => '?string',
        'funcao_externa' => '?string',
        'numero_vagas' => 'int',
        'vagas_deficiente' => '?int',
        'justificativa_contratacao' => 'string',
        'colaborador_substituto' => '?string',
        'possui_indicacao' => '?int-bool',
        'colaboradores_indicados' => '?string',
        'indicador_responsavel' => '?string',
        'aprovado_por' => '?string',
        'data_aprovacao' => '?datetime',
        'remuneracao_mensal' => '?float',
        'horario_trabalho' => '?string',
        'previsao_inicio' => '?datetime',
        'vale_transporte' => '?int',
        'valor_vale_transporte' => '?float',
        'vale_alimentacao' => '?int',
        'valor_vale_alimentacao' => '?float',
        'vale_refeicao' => '?int',
        'valor_vale_refeicao' => '?float',
        'assistencia_medica' => '?int',
        'valor_assistencia_medica' => '?float',
        'plano_odontologico' => '?int',
        'valor_plano_odontologico' => '?float',
        'cesta_basica' => '?int',
        'valor_cesta_basica' => '?float',
        'participacao_resultados' => '?int',
        'valor_participacao_resultados' => '?float',
        'local_trabalho' => '?string',
        'municipio' => '?string',
        'exame_clinico' => '?int',
        'audiometria' => '?int',
        'laudo_cotas' => '?int',
        'exame_outros' => '?string',
        'perfil_geral' => '?string',
        'competencias_tecnicas' => '?string',
        'competencias_comportamentais' => '?string',
        'atividades_associadas' => '?string',
        'observacoes' => '?string',
        'observacoes_selecionador' => '?string',
        'observacoes_gerais' => '?string',
        'estagio' => 'int',
        'status' => 'string',
        'descricao_pendencias' => '?string',
        'data_nascimento' => '?datetime',
        'nome_mae' => '?string',
        'nome_pai' => '?string',
        'rg' => '?string',
        'rg_data_emissao' => '?datetime',
        'rg_orgao_emissor' => '?string',
        'cpf' => '?string',
        'pis' => '?string',
        'departamento_informacoes' => '?string',
    ];

    public function setTipoVaga($value): void
    {
        $this->tipo_vaga = RequisicaoDePessoalTipoVagaEnum::tryFrom($value) ? $value : '';
    }

    public function setRegimeContratacao($value): void
    {
        $this->regime_contratacao = GestaoDeVagaTipoVinculoEnum::tryFrom($value) ? $value : 0;
    }

    public function setJustificativaContratacao($value): void
    {
        $this->justificativa_contratacao = RequisicaoDePessoalJustificativaContratacaoEnum::tryFrom($value) ? $value : '';
    }

    public function setRequisicaoConfidencial($value): void
    {
        $this->requisicao_confidencial = RequisicaoDePessoalConfidencialEnum::tryFrom($value) ? $value : false;
    }

    public function setEstagio($value): void
    {
        $this->estagio = RequisicaoDePessoalEstagioEnum::tryFrom($value) ? $value : 0;
    }

    public function setStatus($value): void
    {
        $this->status = RequisicaoDePessoalStatusEnum::tryFrom($value) ? $value : '';
    }

    public function getUsuarioRequisitanteInterno(): RequisicaoDePessoalEntity|array|null
    {
        return $this->requisitante_interno ? (new RequisicaoDePessoalModel)->find($this->requisitante_interno) : null;
    }
}
