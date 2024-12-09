<?php

namespace App\Controllers\ProcessosSeletivos\BancoDeCandidatos;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Controllers\FiltersTrait;
use App\Libraries\DataTables;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;
use stdClass;

class Home extends BaseController
{
    use FiltersTrait;

    public function index(): string
    {
        $data = $this->getQueryParams();
        $totalFilters = count($data);
        $this->addRequiredParams($data, ['idade_minima', 'idade_maxima', 'qtde_anos', 'periodo_analise']);
        $data['totalFilters'] = $totalFilters;
        return view('processos_seletivos/banco_de_candidatos/home', $data);
    }

    protected function getAllQueryBuilderData(): BaseBuilder
    {
        return db_connect()->table('recrutamento_usuarios AS a')
            ->select('a.data_inscricao, a.nome, a.consentimento, a.cidade AS cod_municipal, a.bairro, a.id')
            ->select('a.profissao_cargo_funcao_1, a.profissao_cargo_funcao_2')
            ->select('a.estado, e.municipio AS cidade, f.tipo AS deficiencia, g.nome AS escolaridade, a.email, a.sexo, d.uf', false)
            ->select(["DATE_FORMAT(a.data_inscricao, '%d/%m/%Y') AS data_inscricao_de"], false)
            ->join('recrutamento_candidatos b', 'b.id_usuario = a.id', 'left')
            ->join('recrutamento_experiencias_profissionais b2', 'b2.id_usuario = a.id', 'left')
            ->join('recrutamento_testes c', 'c.id_candidato = b.id', 'left')
            ->join('estados d', 'd.cod_uf = a.estado', 'left')
            ->join('municipios e', 'e.cod_mun = a.cidade', 'left')
            ->join('deficiencias f', 'f.id = a.deficiencia', 'left')
            ->join('escolaridades g', 'g.id = a.escolaridade', 'left')
            ->where('a.id_empresa', session('id_empresa'));
    }

    protected function setFilters($qb): array
    {
        parse_str($this->request->getPost('filtro'), $filtro);

        $estados = db_connect()->newQuery()
            ->select('s.uf')
            ->fromSubquery($qb, 's')
            ->groupBy('s.uf')
            ->orderBy('s.uf')
            ->get()
            ->getResultArray();
        $estados = ['' => '--'] + array_column($estados, 'uf', 'uf');

        $cidades = db_connect()->newQuery()
            ->select('s.cidade')
            ->fromSubquery($qb, 's')
            ->where('s.uf', $filtro['uf'] ?? null)
            ->groupBy('s.cidade')
            ->orderBy('s.cidade')
            ->get()
            ->getResultArray();
        $cidades = array_column($cidades, 'cidade', 'cidade');

        $bairros = db_connect()->newQuery()
            ->select('s.bairro')
            ->fromSubquery($qb, 's')
            ->where('s.uf', $filtro['uf'] ?? null)
            ->where('s.cidade', $filtro['cidade'] ?? null)
            ->groupBy('s.bairro')
            ->orderBy('s.bairro')
            ->get()
            ->getResultArray();
        $bairros = array_column($bairros, 'bairro', 'bairro');

        $deficiencias = db_connect()->newQuery()
            ->select('s.deficiencia')
            ->fromSubquery($qb, 's')
            ->groupBy('s.deficiencia')
            ->orderBy('s.deficiencia')
            ->get()
            ->getResultArray();
        $deficiencias = array_column($deficiencias, 'deficiencia', 'deficiencia');

        $escolaridades = db_connect()->newQuery()
            ->select('s.escolaridade')
            ->fromSubquery($qb, 's')
            ->groupBy('s.escolaridade')
            ->orderBy('s.escolaridade')
            ->get()
            ->getResultArray();
        $escolaridades = array_column($escolaridades, 'escolaridade', 'escolaridade');

        $sexos = db_connect()->newQuery()
            ->select('s.sexo')
            ->fromSubquery($qb, 's')
            ->groupBy('s.sexo')
            ->orderBy('s.sexo')
            ->get()
            ->getResultArray();
        $sexos = ['' => '--'] + array_column($sexos, 'sexo', 'sexo');

        return [
            'uf' => form_dropdown('', $estados, $filtro['uf'] ?? ''),
            'cidade' => form_multiselect('', $cidades, $filtro['cidade'] ?? []),
            'bairro' => form_multiselect('', $bairros, $filtro['bairro'] ?? []),
            'deficiencia' => form_multiselect('', $deficiencias, $filtro['deficiencia'] ?? []),
            'escolaridade' => form_multiselect('', $escolaridades, $filtro['escolaridade'] ?? []),
            'sexo' => form_multiselect('', $sexos, $filtro['sexo'] ?? []),
        ];
    }

    public function list(): ResponseInterface
    {
        $qb = $this->getAllQueryBuilderData();
        $multiselect = $this->setFilters($qb);

        parse_str($this->request->getPost('filtro'), $filtro);
        $sql = $qb
            ->when($filtro['uf'] ?? null, static function ($q, $uf) {
                return $q->where('a.uf', $uf);
            })
            ->when($filtro['cidade'] ?? null, static function ($q, $cidade) {
                return $q->where('a.cidade', $cidade);
            })
            ->when($filtro['bairro'] ?? null, static function ($q, $bairro) {
                return $q->where('a.bairro', $bairro);
            })
            ->when($filtro['deficiencia'] ?? null, static function ($q, $deficiencia) {
                return $q->where('a.deficiencia', $deficiencia);
            })
            ->when($filtro['escolaridade'] ?? null, static function ($q, $escolaridade) {
                return $q->where('a.escolaridade', $escolaridade);
            })
            ->when($filtro['sexo'] ?? null, static function ($q, $sexo) {
                return $q->where('a.sexo', $sexo);
            })
            ->when($filtro['idade_minima'] ?? null, static function ($q, $idadeMinima) {
                return $q->where("a.data_nascimento <= SUBDATE(NOW(), INTERVAL $idadeMinima YEAR)");
            })
            ->when($filtro['idade_maxima'] ?? null, static function ($q, $idadeMaxima) {
                return $q->where("a.data_nascimento >= SUBDATE(NOW(), INTERVAL $idadeMaxima YEAR)");
            })
            ->groupBy('a.id')
            ->getCompiledSelect();

        $config = [
            'search' => ['nome', 'bairro', 'cidade', 'email', 'profissao_cargo_funcao_1', 'profissao_cargo_funcao_2'],
        ];
        $output = (new DataTables($config))->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->data_inscricao_de,
                $row->nome,
                intval($row->consentimento),
                $row->deficiencia,
                $row->escolaridade,
                ActionCell::goTo(
                    href: url_to('banco_de_candidatos.edit', $row->id),
                    title: 'Editar cadastro sumário',
                    text: '<i class="fas fa-pencil"></i>',
                ) .
                ActionCell::delete(
                    onclick: "deleteCandidato('" . url_to('banco_de_candidatos.delete', $row->id) . "', '$row->nome', '$row->sexo')",
                    title: 'Excluir candidato(a)',
                ) .
                ActionCell::call(
                    onclick: "visualizarHistoricoDeProcessos('" . $row->id . "')",
                    title: 'Visualizar histórico de processos',
                    text: '<i class="fa fa-list"></i> Histórico',
                ),
            ];
        }

        $output->data = $data;
        $output->multiselect = $multiselect;
        return $this->response->setJSON($output);
    }

    public function listHistorico(int $idCandidato = 0): ResponseInterface
    {
        if (empty($idCandidato)) {
            $output = new stdClass();
            $output->draw = (int)$this->request->getPost('draw');
            $output->recordsTotal = 0;
            $output->recordsFiltered = 0;
            $output->data = [];
            return $this->response->setJSON($output);
        }
        $sql = db_connect()
            ->table('requisicoes_pessoal_candidatos AS a')
            ->select('a.id_requisicao, a.desempenho_perfil, a.observacoes')
            ->select(['IFNULL(c.nome, b.cargo_externo) AS cargo'], false)
            ->select(['IFNULL(d.nome, b.funcao_externa) AS funcao'], false)
            ->select("(CASE a.status WHEN 'A' THEN 'Agendado' WHEN 'P' THEN 'Em processo' WHEN 'F' THEN 'Fora do perfil' WHEN 'N' THEN 'Não atende ou recado' WHEN 'R' THEN 'Não responde a mensagem' WHEN 'S' THEN 'Sem interesse' WHEN 'I' THEN 'Telefone errado ou inexistente' END) AS status", false)
            ->select('(CASE WHEN id_usuario IS NOT NULL THEN g.tipo WHEN id_usuario_banco IS NOT NULL THEN f.deficiencia END) AS deficiencia', false)
            ->select('a.data_selecao, a.resultado_selecao')
            ->select('a.data_requisitante, a.resultado_requisitante')
            ->select('a.antecedentes_criminais, a.restricoes_financeiras')
            ->select('a.data_exame_admissional, a.resultado_exame_admissional, a.data_admissao')
            ->select(["DATE_FORMAT(a.data_selecao, '%d/%m/%Y') AS data_selecao_de"], false)
            ->select(["DATE_FORMAT(a.data_requisitante, '%d/%m/%Y') AS data_requisitante_de"], false)
            ->select(["DATE_FORMAT(a.data_exame_admissional, '%d/%m/%Y') AS data_exame_admissional_de"], false)
            ->select(["DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao_de"], false)
            ->join('requisicoes_pessoal b', 'b.id = a.id_requisicao')
            ->join('empresa_cargos c', 'c.id = b.id_cargo', 'left')
            ->join('empresa_funcoes d', 'd.id = b.id_funcao', 'left')
            ->join('recrutamento_usuarios e', 'e.id = a.id_usuario', 'left')
            ->join('recrutamento_google f', 'f.id = a.id_usuario_banco', 'left')
            ->join('deficiencias g', 'g.id = e.deficiencia', 'left')
            ->where('a.id_usuario', $idCandidato)
            ->where('b.id_empresa', session('id_empresa'))
            ->groupBy('a.id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);

        $resutadoSelecao = [
            'A' => 'Selecionado',
            'D' => 'Desistiu',
            'N' => 'Não compareceu',
            'X' => 'Aprovado',
            'R' => 'Reprovado',
            'S' => 'Stand by',
        ];
        $resultadoRequisitante = [
            'A' => 'Selecionado',
            'C' => 'Aprovado',
            'D' => 'Desistiu',
            'N' => 'Não compareceu',
            'X' => 'Aprovado',
            'R' => 'Reprovado',
            'S' => 'Stand by',
        ];
        $antecedentesCriminais = ['1' => 'Antecedentes', '0' => 'Nada consta'];
        $restricoesFinanceiras = ['1' => 'Com restrições', '0' => 'Sem restrições'];
        $resultadoExameAdmissional = ['1' => 'Apto', '0' => 'Não apto'];

        $data = [];
        foreach ($output->data as $row) {
            $desempenhoPerfil = match ($row->desempenho_perfil) {
                'A' => '<i class="fa fa-smile-o text-success" style="font-size: 25px;"></i>',
                'M' => '<i class="fa fa-meh-o text-warning" style="font-size: 25px;"></i>',
                'B' => '<i class="fa fa-frown-o text-danger" style="font-size: 25px;"></i>',
                default => '',
            };

            $data[] = [
                $row->id_requisicao,
                $desempenhoPerfil,
                $row->observacoes,
                $row->cargo,
                $row->funcao,
                $row->status,
                $row->deficiencia,
                $row->data_selecao_de,
                $resutadoSelecao[$row->resultado_selecao] ?? '',
                $row->data_requisitante_de,
                $resultadoRequisitante[$row->resultado_requisitante] ?? '',
                $antecedentesCriminais[$row->antecedentes_criminais] ?? '',
                $restricoesFinanceiras[$row->restricoes_financeiras] ?? '',
                $row->data_exame_admissional_de,
                $resultadoExameAdmissional[$row->resultado_exame_admissional] ?? '',
                $row->data_admissao_de,
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function limpar()
    {
        try {
            db_connect()
                ->table('recrutamento_usuarios')
                ->set('consentimento', null)
                ->where('id_empresa', session('id_empresa'))
                ->where('consentimento', 2)
                ->update();
            return $this->response->setJSON(['message' => 'Candidatos excluídos com sucesso!']);
        } catch (DatabaseException) {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Alguns candidatos não puderam ser excluídos.']);
        }
    }
}