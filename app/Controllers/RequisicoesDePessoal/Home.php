<?php

namespace App\Controllers\RequisicoesDePessoal;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RequisicaoDePessoalEntity;
use App\Enums\GestaoDeVagaTipoVinculoEnum;
use App\Enums\RequisicaoDePessoalConfidencialEnum;
use App\Enums\RequisicaoDePessoalEstagioEnum;
use App\Enums\RequisicaoDePessoalJustificativaContratacaoEnum;
use App\Enums\RequisicaoDePessoalStatusEnum;
use App\Enums\RequisicaoDePessoalTipoVagaEnum;
use App\Enums\UsuarioNivelAcessoEnum;
use App\Enums\UsuarioTipoEnum;
use App\Libraries\DataTables;
use App\Models\EmpresaCargoModel;
use App\Models\EmpresaDepartamentoModel;
use App\Models\EmpresaFuncaoModel;
use App\Models\GestaoDeVagaModel;
use App\Models\MunicipioModel;
use App\Models\RequisicaoDePessoalModel;
use App\Models\UsuarioModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Home extends BaseController
{
    public function index(): string
    {
        $data = $this->getQueryParams();
        $totalFilters = count($data);
        $filters = ['status', 'estagio', 'municipio', 'cargo', 'funcao', 'inicio', 'termino'];
        $data = array_merge(array_combine($filters, array_pad([], count($filters), '')), $data);
        $data = $this->getFilters($data, $filters);
        $data['totalFilters'] = $totalFilters;
        $data['statusSelect'] = RequisicaoDePessoalStatusEnum::enums();
        $data['estagios'] = RequisicaoDePessoalEstagioEnum::enums();
        $data['departamento'] = $this->request->getGet('departamento');
        $data['nivel'] = $this->request->getGet('nivel');
        $data['tipo'] = $this->request->getGet('tipo');
        return view('requisicoes_de_pessoal/home', $data);
    }

    private static function getPermission(): bool
    {
        return !(in_array(session('tipo'), [
                UsuarioTipoEnum::EMPRESA->value,
                UsuarioTipoEnum::SELECIONADOR->value,
                UsuarioTipoEnum::SELECIONADOR_REQUISITANTE->value,
            ]) or in_array(session('nivel'), [
                UsuarioNivelAcessoEnum::ADMINISTRADOR->value,
                UsuarioNivelAcessoEnum::GESTOR->value,
                UsuarioNivelAcessoEnum::SELECIONADOR->value,
                UsuarioNivelAcessoEnum::PRESIDENTE->value,
                UsuarioNivelAcessoEnum::GERENTE->value,
                UsuarioNivelAcessoEnum::COORDENADOR->value,
                UsuarioNivelAcessoEnum::SUPERVISOR->value,
                UsuarioNivelAcessoEnum::DIRETOR->value,
            ]) or
            session('depto') == 'Gestão de Pessoas');
    }

    private static function getPermissionTipo(): bool
    {
        return session('tipo') != UsuarioTipoEnum::EMPRESA->value;
    }

    private static function getPermissionNivel(): bool
    {
        return session('nivel') != UsuarioNivelAcessoEnum::SELECIONADOR->value;
    }

    public function list(): ResponseInterface
    {
        parse_str($this->request->getPost('filtro'), $post);
        $nivelUsuario = session('nivel');
        $representante = session('id');
        $qb = db_connect()
            ->table('requisicoes_pessoal a')
            ->select('a.id, a.numero, a.data_abertura, a.data_fechamento, a.data_cancelamento')
            ->select('a.justificativa_contratacao, a.status, a.estagio, a.selecionador')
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
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao', 'left')
            ->join('empresa_departamentos d', 'd.id = a.id_depto', 'left')
            ->join('empresa_areas e', 'e.id = a.id_area', 'left')
            ->join('empresa_setores f', 'f.id = a.id_setor', 'left')
            ->join('usuarios g', 'g.id = a.requisitante_interno', 'left')
            ->join('empresa_departamentos h', 'h.id = g.id_depto OR h.nome = g.depto', 'left')
            ->where('a.id_empresa', session('id_empresa'));
        if (session('tipo') == UsuarioTipoEnum::FUNCIONARIO->value) {
            if (in_array($nivelUsuario, [NIVEL_ACESSO_COORDENADOR, NIVEL_ACESSO_SUPERVISOR])) {
                $qb->where('a.id_depto', (new UsuarioModel)->select('id_depto')->where('id', $representante));
            } else {
                $qb->groupStart()
                    ->where('g.id', $representante)
                    ->orWhere('a.aprovado_por', $representante)
                    ->groupEnd();
            }
        }
        $qSearch = $qb->get(reset: false)->getResultArray();
        if (!empty($post['status'])) {
            $statusValues = [];
            foreach (explode(',', $post['status']) as $postStatus) {
                $statusValues[] = RequisicaoDePessoalStatusEnum::tryLabel($postStatus)?->value;
            }
            $qb->whereIn('a.status', array_filter($statusValues) + ['']);
        }
        if (!empty($post['estagio'])) {
            $qb->where('a.estagio', RequisicaoDePessoalEstagioEnum::tryLabel($post['estagio'])?->value);
        }
        if (!empty($post['municipio'])) {
            $qb->where('a.municipio', $post['municipio']);
        }
        if (!empty($post['depto'])) {
            $qb->where('a.id_depto', $post['depto']);
        }
        if (!empty($post['cargo'])) {
            $qb->where('a.id_cargo', $post['cargo']);
        }
        if (!empty($post['inicio'])) {
            $dataInicio = date('Y-m-d', strtotime(str_replace('/', '-', $post['inicio'])));
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if (!empty($post['termino'])) {
            $dataTermino = date('Y-m-d', strtotime(str_replace('/', '-', $post['termino'])));
            $qb->where('a.data_fechamento <=', $dataTermino);
        }
        $sql = $qb->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];

        $justificativaContratacao = RequisicaoDePessoalJustificativaContratacaoEnum::labels();
        $estagio = RequisicaoDePessoalEstagioEnum::labels();
        $status = RequisicaoDePessoalStatusEnum::labels();
        $statusDeletada = RequisicaoDePessoalStatusEnum::DELETADA->value;
        $usuarioDiferenteDeEmpresa = self::getPermissionTipo();
        $nivelSelecionador = self::getPermissionNivel();
        $desabilitado = self::getPermission();

        foreach ($output->data as $row) {
            $deletada = $row->status == $statusDeletada;
            $data[] = [
                $row->id,
                $row->data_abertura_de,
                $row->data_fechamento_de,
                $row->data_cancelamento_de,
                $justificativaContratacao[$row->justificativa_contratacao] ?? null,
                $status[$row->status] ?? null,
                $estagio[$row->estagio] ?? null,
                $row->selecionador,
                $row->numero_vagas,
                $row->cargo_funcao,
                $row->depto_area . ' - ' . $row->requisitante,
                $row->numero_vagas,
                $row->previsao_inicio_de,
                $row->cargo_funcao,
                $row->numero_vagas_fechadas,
                $row->numero_vagas_abertas,
                ActionCell::edit(
                    onclick: "editRequisicaoDePessoal('" . url_to('requisicoes_de_pessoal.edit', $row->id) . "')",
                    title: 'Editar requisição de pessoal',
                    disabled: $desabilitado || ($deletada && $usuarioDiferenteDeEmpresa)
                ) .
                ActionCell::delete(
                    onclick: "deleteRequisicaoDePessoal('" . url_to('requisicoes_de_pessoal.delete', $row->id) . "', $row->id)",
                    title: 'Excluir requisição de pessoal',
                    disabled: $desabilitado || $deletada || $nivelSelecionador
                ) .
                ActionCell::call(
                    onclick: "editStatus('" . url_to('requisicoes_de_pessoal.edit_status', $row->id) . "')",
                    title: 'Editar status',
                    text: 'Status',
                    disabled: $desabilitado || $deletada
                ) .
                ActionCell::update(
                    onclick: "publicarVaga('" . url_to('requisicoes_de_pessoal.publicar_vaga', $row->id) . "', $row->requisicao_confidencial)",
                    title: 'Publicar vaga',
                    text: 'Publicar',
                    disabled: $desabilitado || $deletada
                ) .
                ActionCell::goTo(
                    href: url_to('requisicoes_de_pessoal.processo_seletivo', $row->id),
                    title: 'Processo Seletivo',
                    text: 'Processo',
                    disabled: $desabilitado || $deletada
                ) .
                ActionCell::call(
                    onclick: "mostrarAprovados($row->id)",
                    title: 'Mostrar aprovados',
                    text: 'Aprovados',
                    disabled: $deletada
                ) .
                ActionCell::goTo(
                    href: url_to('requisicoes_de_pessoal.relatorio', $row->id),
                    title: 'Imprimir requisição de pessoal',
                    icon: 'print',
                    disabled: $deletada
                ),
                $row->justificativa_contratacao,
                $row->data_aprovacao,
            ];
        }
        $output->data = $data;
        $output->dropdowns = [
            'status' => form_dropdown('', RequisicaoDePessoalStatusEnum::filter(array_unique(array_column($qSearch, 'status'))), $post['status'] ?? ''),
            'estagio' => form_dropdown('', RequisicaoDePessoalEstagioEnum::filter(array_unique(array_column($qSearch, 'estagio'))), $post['estagio'] ?? ''),
            'municipio' => form_dropdown('', ['' => 'Todos'] + array_column($qSearch, 'municipio', 'municipio'), $post['municipio'] ?? ''),
            'cargo' => form_dropdown('', ['' => 'Todos'] + array_column($qSearch, 'cargo', 'cargo'), $post['cargo'] ?? ''),
            'funcao' => form_dropdown('', ['' => 'Todas'] + array_column($qSearch, 'funcao', 'funcao'), $post['funcao'] ?? ''),
        ];
        return $this->response->setJSON($output);
    }

    public function listAprovados(): ResponseInterface
    {
        if ($hasError = self::getPermission()) {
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
        $data = [
            'dropdown_vazia' => ['' => 'selecione...'],
            'requisicoes_confidenciais' => RequisicaoDePessoalConfidencialEnum::dropdown(),
            'tipos_vaga' => RequisicaoDePessoalTipoVagaEnum::dropdown(),
            'grupo_status' => RequisicaoDePessoalStatusEnum::dropdown(),
            'estagios' => RequisicaoDePessoalEstagioEnum::dropdown(),
            'regimes_contratacao' => GestaoDeVagaTipoVinculoEnum::dropdown(),
            'justificativas_contratacao' => RequisicaoDePessoalJustificativaContratacaoEnum::dropdown(),
//            'aprovadores' => RequisicaoDePessoalJustificativaContratacaoEnum::dropdown(),
        ];
        $departamentos = (new EmpresaDepartamentoModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $data['departamentos'] = ['' => 'selecione...'] + array_column($departamentos, 'nome', 'id');
        $cargos = (new EmpresaCargoModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $data['cargos'] = ['' => 'selecione...'] + array_column($cargos, 'nome', 'id');
        $data = array_map(function ($row) {
            return form_dropdown('', $row);
        }, $data);
        return $this->response->setJSON($data);
    }

    public function edit(int $id): ResponseInterface
    {
        if (self::getPermission()) {
            return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição.');
        }
        if (!$data = (new RequisicaoDePessoalModel)->find($id)) {
            throw new PageNotFoundException('Requisição de pessoal não encontrada.');
        }
        if ($data->status == RequisicaoDePessoalStatusEnum::DELETADA->value && self::getPermissionTipo()) {
            return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição.');
        }
        $dropdown = [
            'dropdown_vazia' => ['' => 'selecione...'],
            'requisicoes_confidenciais' => RequisicaoDePessoalConfidencialEnum::dropdown(),
            'tipos_vaga' => RequisicaoDePessoalTipoVagaEnum::dropdown(),
            'grupo_status' => RequisicaoDePessoalStatusEnum::dropdown(),
            'estagios' => RequisicaoDePessoalEstagioEnum::dropdown(),
            'regimes_contratacao' => GestaoDeVagaTipoVinculoEnum::dropdown(),
            'justificativas_contratacao' => RequisicaoDePessoalJustificativaContratacaoEnum::dropdown(),
//            'aprovadores' => RequisicaoDePessoalJustificativaContratacaoEnum::dropdown(),
        ];
        $departamentos = (new EmpresaDepartamentoModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $dropdown['departamentos'] = ['' => 'selecione...'] + array_column($departamentos, 'nome', 'id');
        $cargos = (new EmpresaCargoModel)
            ->where(['id_empresa' => session('id_empresa')])
            ->orderBy('nome')
            ->findAll();
        $dropdown['cargos'] = ['' => 'selecione...'] + array_column($cargos, 'nome', 'id');
        $data->dropdown = array_map(function ($row, $key) use ($data) {
            return form_dropdown('', $row, $data->$key);
        }, $dropdown, array_keys($data));
        return $this->response->setJSON($data);
    }

    public function editStatus(int $id)
    {
        if (self::getPermission()) {
            return $this->response->setStatusCode(403)->setJSON('Acesso negado para edição de status.');
        }
        if ($data = (new RequisicaoDePessoalModel)->find($id)) {
            if ($data->status == RequisicaoDePessoalStatusEnum::DELETADA->value) {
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

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new RequisicaoDePessoalModel, new RequisicaoDePessoalEntity, 'Requisição de pessoal criada com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalModel, $id, 'Requisição de pessoal atualizada com sucesso!', 'Requisição de pessoal não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function saveStatus(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalModel, $id, 'Status atualizado com sucesso!', 'Requisição de pessoal não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RequisicaoDePessoalModel, $id, 'Requisição de pessoal excluída com sucesso!');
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
