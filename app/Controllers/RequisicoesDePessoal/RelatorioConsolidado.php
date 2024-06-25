<?php

namespace App\Controllers\RequisicoesDePessoal;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RelatorioConsolidado extends BaseController
{
    public function index(): string
    {
        return view('requisicoes_de_pessoal/relatorio_consolidado', $this->getFiltros());
    }

    private function getFiltros(bool $isPdf = false): array
    {
        $db = db_connect();
        $usuario = $db->table('usuarios')
            ->select('foto, foto_descricao')
            ->where('id', session('empresa'))
            ->get()
            ->getRow();

        $dataInicio = $this->request->getGet('data_inicio');
        $dataTermino = $this->request->getGet('data_termino');

        $data = [
            'foto' => 'imagens/usuarios/' . $usuario->foto,
            'fotoDescricao' => 'imagens/usuarios/' . $usuario->foto_descricao,
            'queryString' => '',
            'dataInicio' => '',
            'dataTermino' => '',
            'status' => '',
            'totalRequisicoes' => '',
            'totalVagas' => '',
            'nome_requisicao' => '',
            'numero_vagas' => '',
            'numero_contratados' => '',
            'data_abertura' => '',
            'nome_requisitante' => '',
            'previsao_inicio' => '',
            'cargo_funcao' => '',
            'data_aprovacao' => '',
            'aprovado_por' => '',
            'tempo_aprovacao' => '',
            'dias_restantes' => '',
            'spa' => '',
            'local_trabalho' => '',
            'is_pdf' => $isPdf,
        ];

        $subQuery = $db->table('requisicoes_pessoal a')
            ->select('b.*', false)
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id')
            ->where("(b.status != 'E' OR b.status IS NULL)", null, false);
        if ($dataInicio) {
            $subQuery->where('a.data_abertura >=', $dataInicio);
        }
        if ($dataTermino) {
            $subQuery->where('a.data_abertura <=', $dataTermino);
        }

        $data['qtdeCandidatosTrabalhados'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->get()->getNumRows();

        $data['qtdeCandidatosEntrevistadosRh'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.resultado_selecao IS NOT NULL')
            ->get()->getNumRows();

        $data['qtdeCandidatosAprovadosRh'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.resultado_selecao', 'X')
            ->get()->getNumRows();

        $data['qtdeCandidatosEntrevistadosRequisitante'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.resultado_requisitante IS NOT NULL')
            ->get()->getNumRows();

        $data['qtdeCandidatosAprovadosRequisitante'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->whereIn('s.resultado_requisitante', ['C', 'X'])
            ->get()->getNumRows();

        $data['qtdeCandidatosAntecedentesCriminais'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.antecedentes_criminais', 1)
            ->get()->getNumRows();

        $data['qtdeCandidatosRestricoesFinanceiras'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.restricoes_financeiras', 1)
            ->get()->getNumRows();

        $data['qtdeCandidatosAptosExameMedico'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.resultado_exame_admissional', 1)
            ->get()->getNumRows();

        $data['qtdeCandidatosContratados'] = $db->newQuery()
            ->fromSubquery($subQuery, 's')
            ->where('s.aprovado', 1)
            ->get()->getNumRows();

        return $data;
    }

    private function getFiltros2(): array
    {
        $db = db_connect();
        $subquery = $db->table('requisicoes_pessoal a')
            ->select('a.id_depto, b.nome AS depto, a.id_funcao, c.nome AS cargo, d.nome AS funcao', false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_cargos c', 'c.id = a.id_cargo', 'left')
            ->join('empresa_funcoes d', 'd.id = a.id_funcao AND d.id_cargo = c.id', 'left')
            ->where('a.id_empresa', session('empresa'));
        $deptos = $db->newQuery()
            ->select('s.id_depto, s.depto FROM')
            ->fromSubquery($subquery, 's')
            ->orderBy('s.depto', 'ASC')
            ->get()
            ->getResultArray();
        $idDepto = $this->request->getPost('id_depto');
        $cargosFuncoes = $db->newQuery()
            ->select("s.id_funcao, CONCAT_WS('/', s.cargo, s.funcao) AS cargo_funcao", false)
            ->fromSubquery($subquery, 's')
            ->where('s.id_depto', $idDepto)
            ->orWhere("CHAR_LENGTH('$idDepto')", 0)
            ->orderBy('s.cargo', 'ASC')
            ->orderBy('s.funcao', 'ASC')
            ->get()
            ->getResultArray();
        return [
            'deptos' => ['' => 'Todos'] + array_column($deptos, 'depto', 'id_depto'),
            'cargosFuncoes' => ['' => 'Todos'] + array_column($cargosFuncoes, 'cargo_funcao', 'id_funcao'),
        ];
    }

    public function list()
    {

    }
}