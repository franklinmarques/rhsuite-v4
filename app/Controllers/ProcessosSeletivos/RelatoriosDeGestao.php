<?php

namespace App\Controllers\ProcessosSeletivos;

use App\Controllers\BaseController;
use App\Enums\RequisicaoDePessoalCandidato\ResultadoRequisitanteEnum;
use App\Enums\RequisicaoDePessoalCandidato\ResultadoSelecaoEnum;
use App\Enums\RequisicaoDePessoalCandidato\StatusEnum;
use App\Libraries\DataTables;
use CodeIgniter\Database\ResultInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RelatoriosDeGestao extends BaseController
{
    public function index(): string
    {
        return view('processos_seletivos/relatorios_de_gestao', [
            'totalFilters' => count($this->getQueryParams()),
            'mesAnoInicio' => $this->request->getGet('mes_ano_inicio'),
            'mesAnoTermino' => $this->request->getGet('mes_ano_termino'),
        ]);
    }

    public function list(): ResponseInterface
    {
        $mesAnoInicio = $this->request->getPost('mes_ano_inicio');
        $mesAnoTermino = $this->request->getPost('mes_ano_termino');

        $query = $this->listar($mesAnoInicio, $mesAnoTermino);

        $config = [
            'search' => ['selecionador', 'cargo', 'depto', 'area', 'setor', 'requisitante', 'candidato', 'fonte_contratacao'],
        ];

        $output = (new DataTables($config))->generate($query);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->data_abertura_de,
                $row->selecionador,
                $row->cargo,
                $row->numero_vagas,
                $row->depto,
                $row->area,
                $row->setor,
                $row->requisitante,
                $row->previsao_inicio_de,
                $row->deficiencia,
                $row->fonte_contratacao,
                $row->status,
                $row->data_selecao_de,
                $row->resultado_selecao,
                $row->data_requisitante_de,
                $row->resultado_requisitante,
                $row->antecedentes_criminais,
                $row->restricoes_financeiras,
                $row->data_exame_admissional_de,
                $row->resultado_exame_admissional,
                $row->data_admissao_de,
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    private function listar(?string $mesAnoInicio, ?string $mesAnoTermino): false|string|ResultInterface
    {
        return db_connect()
            ->table('requisicoes_pessoal a')
            ->select('a.id, a.data_abertura, a.selecionador')
            ->select(['IFNULL(b.nome, a.cargo_funcao_alternativo) AS cargo, a.numero_vagas'], false)
            ->select('c.nome AS depto, d.nome AS area, d2.nome AS setor')
            ->select(["IF(a.tipo_vaga = 'I', e.nome, f.nome) AS requisitante"], false)
            ->select('a.previsao_inicio, IFNULL(h.nome, j.nome) AS candidato', false)
            ->select(['IFNULL(i.tipo, j.deficiencia) AS deficiencia'], false)
            ->select(["IFNULL(h.fonte_contratacao, IFNULL(j.fonte_contratacao, 'Nenhuma')) AS fonte_contratacao"], false)
            ->select('g.data_selecao, g.data_requisitante')
            ->select(StatusEnum::dbCase('g.status'))
            ->select(ResultadoSelecaoEnum::dbCase('g.resultado_selecao'))
            ->select(ResultadoRequisitanteEnum::dbCase('g.resultado_requisitante'))
            ->select("(CASE g.antecedentes_criminais WHEN 1 THEN 'Antecedentes' WHEN 0 THEN 'Nada consta' END) AS antecedentes_criminais", false)
            ->select("(CASE g.restricoes_financeiras WHEN 1 THEN 'Com restrições' WHEN 0 THEN 'Sem restrições' END) AS restricoes_financeiras", false)
            ->select('g.data_exame_admissional')
            ->select("(CASE g.resultado_exame_admissional WHEN 1 THEN 'Apto' WHEN 0 THEN 'Não apto' END) AS resultado_exame_admissional", false)
            ->select('g.data_admissao')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->select(["DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio_de"], false)
            ->select(["DATE_FORMAT(g.data_selecao, '%d/%m/%Y') AS data_selecao_de"], false)
            ->select(["DATE_FORMAT(g.data_requisitante, '%d/%m/%Y') AS data_requisitante_de"], false)
            ->select(["DATE_FORMAT(g.data_exame_admissional, '%d/%m/%Y') AS data_exame_admissional_de"], false)
            ->select(["DATE_FORMAT(g.data_admissao, '%d/%m/%Y') AS data_admissao_de"], false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_departamentos c', 'c.id = a.id_depto', 'left')
            ->join('empresa_areas d', 'd.id = a.id_area', 'left')
            ->join('empresa_setores d2', 'd2.id = a.id_setor', 'left')
            ->join('usuarios e', 'e.id = a.requisitante_interno', 'left')
            ->join('usuarios f', 'f.id = a.requisitante_externo', 'left')
            ->join('requisicoes_pessoal_candidatos g', 'g.id_requisicao = a.id', 'left')
            ->join('recrutamento_usuarios h', 'h.id = g.id_usuario', 'left')
            ->join('deficiencias i', 'i.id = h.deficiencia', 'left')
            ->join('recrutamento_google j', 'j.id = g.id_usuario_banco', 'left')
            ->when($mesAnoInicio, static function ($query, $mesAnoInicio) {
                $query->where('a.data_abertura >=', $mesAnoInicio . '-01');
            })
            ->when($mesAnoTermino, static function ($query, $mesAnoTermino) {
                $query->where('a.data_abertura <=', date('Y-m-t', strtotime($mesAnoTermino . '-01')));
            })
            ->groupBy(['a.id', 'g.id'])
            ->get();
    }

    public function exportarXlsx(): string
    {
        $mesAnoInicio = $this->request->getGet('mes_ano_inicio');
        $mesAnoTermino = $this->request->getGet('mes_ano_termino');

        $data = $this->listar($mesAnoInicio, $mesAnoTermino)->getResult();

        $html = '<table style="background-color:transparent; border-width: 1px;">
                    <thead>
                        <tr style="background-color: #eee; font-weight: bold; text-align: center; vertical-align: middle;">
                            <td rowspan="2">Req.</td>
                            <td rowspan="2">Abertura</td>
                            <td rowspan="2">Selecionador(a)</td>
                            <td rowspan="2">Cargo da vaga</td>
                            <td rowspan="2">Total de vagas</td>
                            <td rowspan="2">Departamento</td>
                            <td rowspan="2">&Aacute;rea</td>
                            <td rowspan="2">Setor</td>
                            <td rowspan="2">Empresa/Requisitante</td>
                            <td rowspan="2">Previs&atilde;o in&iacute;cio</td>
                            <td colspan="3">Candidato</td>
                            <td colspan="2">Sele&ccedil;&atilde;o</td>
                            <td colspan="2">Requisitante</td>
                            <td colspan="1">Antecedentes criminais</td>
                            <td colspan="1">Restri&ccedil;&otilde;es financeiras</td>
                            <td colspan="2">Exame m&eacute;dico admissional</td>
                            <td rowspan="2">Data admiss&atilde;o</td>
                        </tr>
                        <tr style="background-color: #eee; font-weight: bold; text-align: center; ">
                            <td>Defici&ecirc;ncia</td>
                            <td>Fonte</td>
                            <td>Status</td>
                            <td>Data</td>
                            <td>Resultado</td>
                            <td>Data</td>
                            <td>Resultado</td>
                            <td>Resultado</td>
                            <td>Resultado</td>
                            <td>Data</td>
                            <td>Resultado</td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($data as $row) {
            $html .= '<tr style="vertical-align: top;"">';
            $html .= '<td style="text-align: right;">' . $row->id . '</td>';
            $html .= '<td style="text-align: center;">' . $row->data_abertura_de . '</td>';
            $html .= '<td>' . htmlentities($row->selecionador) . '</td>';
            $html .= '<td>' . htmlentities($row->cargo) . '</td>';
            $html .= '<td style="text-align: right;">' . $row->numero_vagas . '</td>';
            $html .= '<td>' . htmlentities($row->depto) . '</td>';
            $html .= '<td>' . htmlentities($row->area) . '</td>';
            $html .= '<td>' . htmlentities($row->setor) . '</td>';
            $html .= '<td>' . htmlentities($row->requisitante) . '</td>';
            $html .= '<td style="text-align: center;">' . $row->previsao_inicio_de . '</td>';
            $html .= '<td>' . htmlentities($row->deficiencia) . '</td>';
            $html .= '<td>' . htmlentities($row->fonte_contratacao) . '</td>';
            $html .= '<td>' . htmlentities($row->status) . '</td>';
            $html .= '<td style="text-align: center;">' . $row->data_selecao_de . '</td>';
            $html .= '<td>' . htmlentities($row->resultado_selecao) . '</td>';
            $html .= '<td style="text-align: center;">' . $row->data_requisitante_de . '</td>';
            $html .= '<td>' . htmlentities($row->resultado_requisitante) . '</td>';
            $html .= '<td>' . htmlentities($row->antecedentes_criminais) . '</td>';
            $html .= '<td>' . htmlentities($row->restricoes_financeiras) . '</td>';
            $html .= '<td style="text-align: center;">' . $row->data_exame_admissional_de . '</td>';
            $html .= '<td>' . htmlentities($row->resultado_exame_admissional) . '</td>';
            $html .= '<td style="text-align: center;">' . $row->data_admissao_de . '</td>';

            $html .= '</tr>';
        }

        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D,d M YH:i:s') . ' GMT');
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Content-type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="Gestão de Processos Seletivos - Relatórios de Gestão.xls"');
        header('Content-Description: PHP Generated Data');

        $html .= '</body></table>';

        return $html;
    }
}
