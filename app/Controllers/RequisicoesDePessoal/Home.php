<?php

namespace App\Controllers\RequisicoesDePessoal;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Controllers\FiltersTrait;
use App\Entities\RequisicaoDePessoalEntity;
use App\Enums\GestaoDeVaga\TipoVinculoEnum;
use App\Enums\RequisicaoDePessoal\ConfidencialEnum;
use App\Enums\RequisicaoDePessoal\EstagioEnum;
use App\Enums\RequisicaoDePessoal\JustificativaContratacaoEnum;
use App\Enums\RequisicaoDePessoal\StatusEnum;
use App\Enums\RequisicaoDePessoal\TipoVagaEnum;
use App\Enums\Usuario\NivelAcessoEnum;
use App\Enums\Usuario\TipoEnum;
use App\Libraries\DataTables;
use App\Models\EmpresaCargoModel;
use App\Models\EmpresaDepartamentoModel;
use App\Models\GestaoDeVagaModel;
use App\Models\RequisicaoDePessoalModel;
use App\Models\UsuarioModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Email\Email;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Home extends BaseController
{
    use FiltersTrait;

    public function index(?string $modulo = null): string
    {
        $data = $this->getQueryParams();
        $totalFilters = count($data);
        $this->addRequiredParams($data, ['inicio', 'termino']);
        $data['modulo'] = match ($modulo) {
            'cd' => ' - Cuidadores',
            'ei' => ' - Educação Inclusiva',
            'papd' => ' - Pacientes',
            'st' => ' - Serviços Terceirizados',
            default => '',
        };
        $data['totalFilters'] = $totalFilters;
        return view('requisicoes_de_pessoal/home', $data);
    }

    private static function getPermissionGestor(): bool
    {
        return (in_array(session('tipo'), [
                TipoEnum::EMPRESA->value,
                TipoEnum::SELECIONADOR->value,
                TipoEnum::SELECIONADOR_REQUISITANTE->value,
            ]) or in_array(session('nivel'), [
                NivelAcessoEnum::ADMINISTRADOR->value,
                NivelAcessoEnum::GESTOR->value,
                NivelAcessoEnum::SELECIONADOR->value,
                NivelAcessoEnum::PRESIDENTE->value,
                NivelAcessoEnum::GERENTE->value,
                NivelAcessoEnum::COORDENADOR->value,
                NivelAcessoEnum::SUPERVISOR->value,
                NivelAcessoEnum::DIRETOR->value,
            ]) or
            session('depto') == 'Gestão de Pessoas');
    }

    private static function getPermissionTipoEmpresa(): bool
    {
        return session('tipo') == TipoEnum::EMPRESA->value;
    }

    private static function getPermissionNivelSelecionador(): bool
    {
        return session('nivel') == NivelAcessoEnum::SELECIONADOR->value;
    }

    protected function getAllQueryBuilderData(): BaseBuilder
    {
        $representante = session('id');
        return db_connect()
            ->table('requisicoes_pessoal a')
            ->select('a.id, a.numero, a.data_abertura, a.data_fechamento, a.data_cancelamento')
            ->select(JustificativaContratacaoEnum::dbCase('a.justificativa_contratacao'))
            ->select(StatusEnum::dbCase('a.status'))
            ->select(EstagioEnum::dbCase('a.estagio'))
            ->select('a.selecionador')
            ->select(["CONCAT_WS('/', b.nome, c.nome) AS cargo_funcao"], false)
            ->select(["CONCAT_WS('/', d.nome, e.nome) AS depto_area"], false)
            ->select('a.numero_vagas, a.previsao_inicio, a.tipo_vaga')
            ->select('a.numero_vagas AS numero_vagas_fechadas, NULL AS numero_vagas_abertas', false)
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento_de"], false)
            ->select(["DATE_FORMAT(a.data_cancelamento, '%d/%m/%Y') AS data_cancelamento_de"], false)
            ->select(["DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio_de"], false)
            ->select(["CONCAT_WS(' - ', CONCAT_WS('/', d.nome, e.nome), f.nome) AS estrutura"], false)
            ->select(["IF(a.tipo_vaga = 'I', g.nome, a.requisitante_externo) AS requisitante"], false)
            ->select('a.requisitante_interno, a.aprovado_por, a.data_aprovacao, a.requisicao_confidencial, a.data_processo_seletivo')
            ->select('a.municipio, b.nome AS cargo, d.nome AS departamento')
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao', 'left')
            ->join('empresa_departamentos d', 'd.id = a.id_depto', 'left')
            ->join('empresa_areas e', 'e.id = a.id_area', 'left')
            ->join('empresa_setores f', 'f.id = a.id_setor', 'left')
            ->join('usuarios g', 'g.id = a.requisitante_interno', 'left')
            ->join('empresa_departamentos h', 'h.id = g.id_depto OR h.nome = g.depto', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->when(session('tipo') == TipoEnum::FUNCIONARIO->value, static function ($qb) use ($representante) {
                if (in_array(session('nivel'), [NIVEL_ACESSO_COORDENADOR, NIVEL_ACESSO_SUPERVISOR])) {
                    $qb->where('a.id_depto', (new UsuarioModel)->select('id_depto')->where('id', $representante));
                } else {
                    $qb->groupStart()
                        ->where('g.id', $representante)
                        ->orWhere('a.aprovado_por', $representante)
                        ->groupEnd();
                }
            })
            ->groupBy('a.id');
    }

    protected function setFilters(BaseBuilder $qb): array
    {
        $qSearch = $qb->get(reset: false)->getResultArray();
        parse_str($this->request->getPost('filtro'), $post);
        return [
            'status' => form_dropdown('', StatusEnum::filter(array_filter(array_unique(array_column($qSearch, 'status')))), $post['status'] ?? ''),
            'estagio' => form_dropdown('', EstagioEnum::filter(array_filter(array_unique(array_column($qSearch, 'estagio')))), $post['estagio'] ?? ''),
            'municipio' => form_dropdown('', ['' => 'Todos'] + array_column($qSearch, 'municipio', 'municipio'), $post['municipio'] ?? ''),
            'departamento' => form_dropdown('', ['' => 'Todos'] + array_column($qSearch, 'departamento', 'departamento'), $post['departamento'] ?? ''),
            'cargo' => form_dropdown('', ['' => 'Todos'] + array_column($qSearch, 'cargo', 'cargo'), $post['cargo'] ?? ''),
        ];
    }

    public function list(): ResponseInterface
    {
        $qb = $this->getAllQueryBuilderData();
        $dropdown = $this->setFilters($qb);
        parse_str($this->request->getPost('filtro'), $post);
        $sql = $qb
            ->when($post['status'] ?? null, static function ($qb, $status) {
                $statusValues = [];
                foreach (explode(',', $status) as $postStatus) {
                    $statusValues[] = StatusEnum::tryLabel($postStatus)?->label();
                }
                $qb->whereIn('a.status', array_filter($statusValues) + ['']);
            })
            ->when($post['estagio'] ?? null, static function ($qb, $estagio) {
                $qb->where('a.estagio', EstagioEnum::tryLabel($estagio)?->label());
            })
            ->when($post['municipio'] ?? null, static function ($qb, $municipio) {
                $qb->where('a.municipio', $municipio);
            })
            ->when($post['departamento'] ?? null, static function ($qb, $departamento) {
                $qb->where('d.nome', $departamento);
            })
            ->when($post['cargo'] ?? null, static function ($qb, $cargo) {
                $qb->where('b.nome', $cargo);
            })
            ->when($post['inicio'] ?? null, static function ($qb, $inicio) {
                $dataInicio = date('Y-m-d', strtotime(str_replace('/', '-', $inicio)));
                $qb->where('a.data_abertura >=', $dataInicio);
            })
            ->when($post['termino'] ?? null, static function ($qb, $termino) {
                $dataTermino = date('Y-m-d', strtotime(str_replace('/', '-', $termino)));
                $qb->where('a.data_fechamento <=', $dataTermino);
            })
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];

        $statusEnumDeletada = StatusEnum::DELETADA->value;
        $usuarioIsGestor = self::getPermissionGestor();
        $usuarioIsTipoEmpresa = self::getPermissionTipoEmpresa();
        $usuarioIsNivelSelecionador = self::getPermissionNivelSelecionador();

        foreach ($output->data as $row) {
            $statusDeletada = $row->status == $statusEnumDeletada;
            $data[] = [
                $row->id,
                $row->data_abertura_de,
                $row->data_fechamento_de,
                $row->data_cancelamento_de,
                $row->justificativa_contratacao,
                $row->status,
                $row->estagio,
                $row->selecionador,
                $row->numero_vagas,
                $row->cargo_funcao,
                $row->depto_area . ' - ' . $row->requisitante,
                $row->numero_vagas,
                $row->previsao_inicio_de,
                $row->cargo_funcao,
                $row->numero_vagas_fechadas,
                $row->numero_vagas_abertas,
                ButtonCell::edit(
                    onclick: "editRequisicaoDePessoal('" . url_to('requisicoes_de_pessoal.edit', $row->id) . "')",
                    title: 'Editar requisição de pessoal',
                    disabled: !$usuarioIsGestor || $statusDeletada && !$usuarioIsTipoEmpresa
                ) .
                ButtonCell::delete(
                    onclick: "deleteRequisicaoDePessoal('" . url_to('requisicoes_de_pessoal.delete', $row->id) . "', $row->id)",
                    title: 'Excluir requisição de pessoal',
                    disabled: !$usuarioIsGestor || $statusDeletada || $usuarioIsNivelSelecionador
                ) .
                ButtonCell::call(
                    onclick: "editStatus('" . url_to('requisicoes_de_pessoal.edit_status', $row->id) . "')",
                    title: 'Editar status',
                    text: 'Status',
                    disabled: !$usuarioIsGestor || $statusDeletada
                ) .
                (
                $row->requisicao_confidencial ?
                    ButtonCell::warning(
                        onclick: "publicarVagaConfidencial('" . url_to('requisicoes_de_pessoal.publicar_vaga', $row->id) . "', $row->id)",
                        title: 'Publicar vaga confidencial',
                        text: 'Publicar',
                        disabled: !$usuarioIsGestor || $statusDeletada
                    ) :
                    ButtonCell::update(
                        onclick: "publicarVaga('" . url_to('requisicoes_de_pessoal.publicar_vaga', $row->id) . "')",
                        title: 'Publicar vaga',
                        text: 'Publicar',
                        disabled: !$usuarioIsGestor || $statusDeletada
                    )
                ) .
                ButtonCell::goTo(
                    href: url_to('processo_seletivo', $row->id),
                    title: 'Processo Seletivo',
                    text: 'Processo',
                    disabled: $usuarioIsGestor ? $statusDeletada : true
                ) .
                ButtonCell::call(
                    onclick: "mostrarAprovados($row->id)",
                    title: 'Mostrar aprovados',
                    text: 'Aprovados',
                    disabled: $usuarioIsGestor && $statusDeletada
                ) .
                ButtonCell::goTo(
                    href: url_to('requisicoes_de_pessoal.relatorio', $row->id),
                    title: 'Imprimir requisição de pessoal',
                    icon: 'print',
                    disabled: $usuarioIsGestor && $statusDeletada
                ),
                $row->justificativa_contratacao,
                $row->data_aprovacao,
            ];
        }
        $output->data = $data;
        $output->dropdown = $dropdown;
        return $this->response->setJSON($output);
    }

    public function listAprovados(): ResponseInterface
    {
        if ($hasError = !self::getPermissionGestor()) {
            $rows = [];
        } else {
            $rows = db_connect()
                ->table('requisicoes_pessoal a')
                ->select('c.nome')
                ->select("DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura", false)
                ->select("DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento", false)
                ->select("DATE_FORMAT(a.data_aprovacao, '%d/%m/%Y') AS data_aprovacao", false)
                ->select("DATE_FORMAT(b.data_selecao, '%d/%m/%Y') AS data_selecao", false)
                ->select("DATE_FORMAT(b.data_requisitante, '%d/%m/%Y') AS data_requisitante", false)
                ->select("DATE_FORMAT(b.data_admissao, '%d/%m/%Y') AS data_admissao", false)
                ->select('DATEDIFF(a.data_aprovacao, a.data_abertura) AS total_data_aprovacao', false)
                ->select('DATEDIFF(b.data_selecao, a.data_abertura) AS total_data_selecao', false)
                ->select('DATEDIFF(b.data_requisitante, a.data_abertura) AS total_data_requisitante', false)
                ->select('DATEDIFF(a.data_fechamento, a.data_abertura) AS total_data_fechamento', false)
                ->select('DATEDIFF(b.data_admissao, a.data_abertura) AS total_data_admissao', false)
                ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id', 'left')
                ->join('recrutamento_usuarios c', 'c.id = b.id_usuario', 'left')
                ->join('deficiencias d', 'd.id = c.deficiencia', 'left')
                ->where('a.id', $this->request->getPost('id'))
                ->where('b.aprovado', 1)
                ->get()
                ->getResult();
        }
        $data = [];
        $totalDias = [];
        foreach ($rows as $row) {
            $data[] = [
                $row->nome,
                $row->data_abertura,
                $row->data_aprovacao,
                $row->data_selecao,
                $row->data_requisitante,
                $row->data_fechamento,
                $row->data_admissao,
            ];
            if (empty($totalDias)) {
                $totalDias = [
                    $row->total_data_aprovacao,
                    $row->total_data_selecao,
                    $row->total_data_requisitante,
                    $row->total_data_fechamento,
                    $row->total_data_admissao,
                ];
            }
        }
        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => count($rows),
            'recordsFiltered' => count($rows),
            'data' => $data,
            'total_dias' => $totalDias,
            'alert' => $hasError ? 'Acesso negado à lista de candidatos aprovados.' : null,
        ];
        return $this->response->setJSON($output);
    }

    public function new(): ResponseInterface
    {
        $empresa = session('id_empresa');
        $data = db_connect()
            ->table('requisicoes_pessoal')
            ->select('IFNULL(MAX(id) + 1, 1) AS id', false)
            ->select("DATE_FORMAT(NOW(), '%d/%m/%Y') AS data_abertura", false)
            ->get()
            ->getRow();
        $sqlAprovadores = db_connect()
            ->table('requisicoes_pessoal_aprovadores a')
            ->select('a.id_usuario AS id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $empresa)
            ->orderBy('b.nome', 'asc')
            ->get()
            ->getResult();
        $aprovadores = ['' => 'selecione...'] + array_column($sqlAprovadores, 'nome', 'id');
        $data->aprovado_por = form_dropdown('aprovado_por', $aprovadores, '');
        $data->departamento_informacoes = 'Nome do colaborador (1)
Nome do pai (1)
Nome da mãe (1)
Data de nascimento (1)
RG (1)
Data de emissão RG (1)
Órgão expedidor RG (1)
CPF (1)
PIS (1)
--------------------------
Nome do colaborador (2)
Nome do pai (2)
Nome da mãe (2)
Data de nascimento (2)
RG (2)
Data de emissão RG (2)
Órgão expedidor RG (2)
CPF (2)
PIS (2)';
        return $this->response->setJSON($data);
    }

    public function edit(int $id): ResponseInterface
    {
        if (!self::getPermissionGestor()) {
            return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição.');
        }
        if (!$data = (new RequisicaoDePessoalModel)->find($id)) {
            throw new PageNotFoundException('Requisição de pessoal não encontrada.');
        }
        if ($data->status == StatusEnum::DELETADA->value && !self::getPermissionTipoEmpresa()) {
            return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição.');
        }
        $departamentos = (new EmpresaDepartamentoModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $departamentos = ['' => 'selecione...'] + array_column($departamentos, 'nome', 'id');
        $cargos = (new EmpresaCargoModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $cargos = ['' => 'selecione...'] + array_column($cargos, 'nome', 'id');

        $data->dropdown = [
            'dropdown_vazia' => ['' => 'selecione...'],
            'requisicoes_confidenciais' => ConfidencialEnum::dropdown(),
            'tipos_vaga' => TipoVagaEnum::dropdown(),
            'grupo_status' => StatusEnum::dropdown(),
            'estagios' => EstagioEnum::dropdown(),
            'regimes_contratacao' => TipoVinculoEnum::dropdown(),
            'justificativas_contratacao' => JustificativaContratacaoEnum::dropdown(),
            'departamentos' => form_dropdown('', $departamentos, $data->departamento_informacoes),
            'cargos' => form_dropdown('', $cargos, $data->cargo),
        ];
        return $this->response->setJSON($data);
    }

    public function editStatus(int $id)
    {
        if (!self::getPermissionGestor()) {
            return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição de status.');
        }
        if ($data = (new RequisicaoDePessoalModel)->find($id)) {
            if ($data->status == StatusEnum::DELETADA->value) {
                return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição de status.');
            }
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Requisição de pessoal não encontrada.');
    }

    private function getModelos(int $idModelo = null): string
    {
        $modelos = (new RequisicaoDePessoalModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $dropdown = ['' => 'selecione...'] + array_column($modelos, 'nome', 'id');
        return form_dropdown('', $dropdown, $idModelo);
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new RequisicaoDePessoalModel, new RequisicaoDePessoalEntity, 'Requisição de pessoal criada com sucesso!');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalModel, $id, 'Requisição de pessoal atualizada com sucesso!', 'Requisição de pessoal não encontrada.');
    }

    public function saveStatus(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalModel, $id, 'Status atualizado com sucesso!', 'Requisição de pessoal não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RequisicaoDePessoalModel, $id, 'Requisição de pessoal excluída com sucesso!');
    }

    public function informarPendencia(int $id)
    {
        if (is_null((new RequisicaoDePessoalModel)->find($id))) {
            return $this->response->setStatusCode(400, 'Requisição de Pessoal não encontrada ou inexistente.');
        }
        $selecionador = (new UsuarioModel)->find(session('id'));
        $requisitante = (new UsuarioModel)->find($this->request->getPost('requisitante_interno'));
        $emailService = (new Email)
            ->setFrom($selecionador->email, $selecionador->nome)
            ->setTo($requisitante->email)
            ->setSubject("Pendência na Requisição de Pessoal  Nº $id.")
            ->setMessage(view('requisicoes_de_pessoal/email_pendencias', [
                'mensagem' => nl2br($this->request->getPost('descricao_pendencias')),
            ]))
            ->setMailType('html');
        if (!$emailService->send()) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $emailService->printDebugger()]);
        }
        return $this->response->setJSON(['message' => 'E-mail enviado com sucesso.']);
    }

    /**
     * @throws ReflectionException
     */
    public function publicarVaga(int $id): ResponseInterface
    {
        $data = db_connect()
            ->table('requisicoes_pessoal a')
            ->select('a.id_empresa')
            ->select('a.data_abertura')
            ->select(["IF(a.status = 'A', 1, 0) AS status"], false)
            ->select('a.id AS id_requisicao_pessoal')
            ->select('a.id_cargo')
            ->select('a.id_funcao')
            ->select('a.id_funcao')
            ->select('a.cargo_funcao_alternativo')
            ->select('a.perfil_geral AS perfil_profissional_desejado')
            ->select('a.numero_vagas AS quantidade')
            ->select('d.estado AS estado_vaga')
            ->select('a.municipio AS cidade_vaga')
            ->select('a.local_trabalho AS bairro_vaga')
            ->select('a.regime_contratacao AS tipo_vinculo')
            ->select(['IFNULL(a.remuneracao_mensal, 0) AS remuneracao'], false)
            ->select("(CASE a.vale_transporte WHEN 1 THEN 'vale transporte' END) AS vale_transporte", false)
            ->select("(CASE a.vale_alimentacao WHEN 1 THEN 'vale alimentação' END) AS vale_alimentacao", false)
            ->select("(CASE a.vale_refeicao WHEN 1 THEN 'vale refeição' END) AS vale_refeicao", false)
            ->select("(CASE a.cesta_basica WHEN 1 THEN 'cesta básica' END) AS cesta_basica", false)
            ->select("(CASE a.assistencia_medica WHEN 1 THEN 'assistência médica' END) AS assistencia_medica", false)
            ->select("(CASE a.plano_odontologico WHEN 1 THEN 'plano odontológico' END) AS plano_odontologico", false)
            ->select("(CASE a.participacao_resultados WHEN 1 THEN 'ajuda de custo' END) AS participacao_resultados", false)
            ->select('NULL AS beneficios', false)
            ->select('a.horario_trabalho')
            ->select(["CONCAT(b.nome, ' ', b.telefone) AS contato_selecionador"], false)
            ->join('usuarios b', 'b.nome = a.selecionador', 'left')
            ->join('municipios c', 'c.municipio = a.municipio', 'left')
            ->join('estados d', 'd.cod_uf = c.cod_uf', 'left')
            ->where('a.id', $id)
            ->get()
            ->getRowArray();
        $camposBeneficios = [
            'vale_transporte' => $data['vale_transporte'],
            'vale_alimentacao' => $data['vale_alimentacao'],
            'vale_refeicao' => $data['vale_refeicao'],
            'cesta_basica' => $data['cesta_basica'],
            'assistencia_medica' => $data['assistencia_medica'],
            'plano_odontologico' => $data['plano_odontologico'],
            'participacao_resultados' => $data['participacao_resultados'],
        ];
        if (count($beneficios = array_filter($camposBeneficios))) {
            $data['beneficios'] = ucfirst(implode(', ', $beneficios));
        }
        $data = array_diff_key($data, $camposBeneficios);
        $gestaoVagaModel = new GestaoDeVagaModel;
        if ($gestaoVagaEntity = $gestaoVagaModel->where(['id_requisicao_pessoal' => $id])->find()) {
            $data['codigo'] = $gestaoVagaEntity->codigo;
        }
        if ($gestaoVagaModel->save($data)) {
            return $this->response
                ->setStatusCode($gestaoVagaModel->getInsertID() ? 201 : 200)
                ->setJSON(['message' => 'Vaga publicada com sucesso.']);
        }
        return $this->response->setStatusCode(400)->setJSON('Erro ao publicar a vaga.');
    }
}
