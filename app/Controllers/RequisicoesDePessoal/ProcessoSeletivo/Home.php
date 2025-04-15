<?php

namespace App\Controllers\RequisicoesDePessoal\ProcessoSeletivo;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Libraries\DataTables;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(int $idRequisicaoDePessoal): string
    {
        $estagios = db_connect()
            ->table('requisicoes_pessoal_estagios')
            ->select('id, nome')
            ->where('id_empresa', session('id_empresa'))
            ->get()
            ->getResult();
        $estagios = ['' => 'selecione...'] + array_column($estagios, 'nome', 'id');
        return view('requisicoes_de_pessoal/processo_seletivo', [
            'idRequisicaoDePessoal' => $idRequisicaoDePessoal,
            'totalFilters' => 0,
            'estagios' => $estagios,
        ]);
    }

    public function recuperarDados(int $idTipo): ResponseInterface
    {
        $estagios = db_connect()
            ->table('requisicoes_pessoal_estagios')
            ->select('mensagem')
            ->where('id_empresa', session('id_empresa'))
            ->where('id', $idTipo)
            ->get()
            ->getRow();
        return $this->response->setJSON(['mensagem' => $estagios->mensagem ?? null]);
    }

    public function relatorioProcessoSeletivo(): string
    {
        return view('requisicoes_de_pessoal/relatorio_processo_seletivo');
    }

    public function list(int $idRequisicaoDePessoal): ResponseInterface
    {
        $post = $this->request->getPost();
        $subquerySomaPeso = db_connect()
            ->table('recrutamento_alternativas AS f1')
            ->select('g1.id_modelo')
            ->selectMax('f1.peso', 'peso')
            ->join('recrutamento_perguntas g1', 'g1.id = f1.id_pergunta')
            ->groupBy('g1.id');
        $somaPeso = db_connect()
            ->newQuery()
            ->selectSum('x.peso')
            ->fromSubquery($subquerySomaPeso, 'x')
            ->where('x.id_modelo', 'g.id');
        $somaResposta = db_connect()
            ->table('requisicoes_pessoal_resultados AS h')
            ->selectSum('i.peso')
            ->join('recrutamento_alternativas i', 'i.id = h.id_alternativa')
            ->where('h.id_teste', 'f.id');
        $subqueryS = db_connect()
            ->table('requisicoes_pessoal as a')
            ->select(["a.id, CONCAT(b.nome, '/', c.nome) AS cargo_funcao, d.id AS id_candidato"])
            ->select('d.id_usuario, d.observacoes, d.desempenho_perfil')
            ->select(["IF(CHAR_LENGTH(d.observacoes) > 0, 'Obs', '') AS observacoes2"])
            ->select(["IFNULL(e.nome, i.nome) AS candidato"])
            ->select(["IFNULL(e.telefone, i.telefone) AS telefone"])
            ->select(["IFNULL(e.email, i.email) AS email"])
            ->select(["IFNULL(h.tipo, i.deficiencia) AS deficiencia"])
            ->select(["IFNULL(e.fonte_contratacao, IFNULL(i.fonte_contratacao, 'Nenhuma')) AS fonte_contratacao"])
            ->select(["DATE_FORMAT(d.data_selecao, '%d/%m/%Y %H:%i') AS data_selecao"])
            ->select(["CASE d.resultado_selecao
                          WHEN 'A' THEN 'Selecionado'
                          WHEN 'D' THEN 'Desistiu'
                          WHEN 'N' THEN 'Não compareceu'
                          WHEN 'X' THEN 'Aprovado'
                          WHEN 'R' THEN 'Reprovado'
                          WHEN 'S' THEN 'Stand by'
                          END AS resultado_selecao"])
            ->select(["DATE_FORMAT(d.data_requisitante, '%d/%m/%Y %H:%i') AS data_requisitante"])
            ->select(["CASE d.resultado_requisitante
                          WHEN 'A' THEN 'Selecionado'
                          WHEN 'C' THEN 'Aprovado'
                          WHEN 'D' THEN 'Desistiu'
                          WHEN 'N' THEN 'Não compareceu'
                          WHEN 'X' THEN 'Aprovado'
                          WHEN 'R' THEN 'Reprovado'
                          WHEN 'S' THEN 'Stand by'
                          END AS resultado_requisitante"])
            ->select(["CASE d.antecedentes_criminais
                          WHEN 1 THEN 'Antecedentes'
                          WHEN 0 THEN 'Nada consta'
                          END AS antecedentes_criminais"])
            ->select(["CASE d.restricoes_financeiras
                          WHEN 1 THEN 'Com restrições'
                          WHEN 0 THEN 'Sem restrições'
                          END AS restricoes_financeiras"])
            ->select(["DATE_FORMAT(d.data_exame_admissional, '%d/%m/%Y %H:%i') AS data_exame_admissional"])
            ->select('d.endereco_exame_admissional')
            ->select(["CASE d.resultado_exame_admissional
                          WHEN 1 THEN 'Apto'
                          WHEN 0 THEN 'Não apto'
                          END AS resultado_exame_admissional"])
            ->select(["DATE_FORMAT(d.data_admissao, '%d/%m/%Y') AS data_admissao"])
            ->select('d.status')
            ->select(["CASE d.status
                          WHEN 'A' THEN 'Agendado'
                          WHEN 'P' THEN 'Em processo'
                          WHEN 'F' THEN 'Fora do perfil'
                          WHEN 'N' THEN 'Não atende ou recado'
                          WHEN 'R' THEN 'Não responde mensagem'
                          WHEN 'S' THEN 'Sem interesse'
                          WHEN 'I' THEN 'Telefone errado'
                          END AS nome_status"])
            ->select('d.aprovado, g.tipo AS tipo_modelo')
            ->selectSubquery($somaPeso, 'soma_peso')
            ->selectSubquery($somaResposta, 'soma_resposta')
            ->select(["CASE g.tipo 
                          WHEN g.tipo = 'C' THEN ''
                          WHEN g.tipo = 'D' THEN (SELECT k.resposta FROM requisicoes_pessoal_resultados k WHERE k.id_teste = f.id)
                          WHEN g.tipo = 'F' THEN (SELECT ROUND(SUM(IF(CHAR_LENGTH(k.resposta) > 0, 1, k.resposta)) / COUNT(k.id), 1) 
                                                  FROM requisicoes_pessoal_resultados k 
                                                  WHERE k.id_teste = f.id)
                          WHEN g.tipo IN ('E', 'I') THEN (SELECT ROUND(SUM(nota) / COUNT(id), 1) 
                                                          FROM requisicoes_pessoal_resultados 
                                                          WHERE id_teste = f.id)
                          END AS aproveitamento1"])
            ->selectAvg('f.nota_aproveitamento', 'aproveitamento2')
            ->join('requisicoes_pessoal_candidatos d', 'd.id_requisicao = a.id')
            ->join('recrutamento_usuarios e', 'e.id = d.id_usuario', 'left')
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao', 'left')
            ->join('requisicoes_pessoal_testes f', 'f.id_candidato = d.id', 'left')
            ->join('recrutamento_modelos g', 'g.id = f.id_modelo', 'left')
            ->join('deficiencias h', 'h.id = e.deficiencia', 'left')
            ->join('recrutamento_google i', 'i.id = d.id_usuario_banco', 'left')
            ->groupStart()
            ->where('d.status !=', 'E')
            ->orWhere('d.status')
            ->groupEnd()
            ->when($idRequisicaoDePessoal, static function ($q, $v) {
                $q->where('a.id', $v);
            })
            ->when($post['candidato'], static function ($q, $v) {
                $q->groupStart()
                    ->where('e.nome', $v)
                    ->orWhere('i.nome', $v)
                    ->groupEnd();
            })
            ->when($post['status'], static function ($q, $v) {
                $q->whereIn('d.status', preg_replace('/\w/', '\'$0\'', $v));
            })
            ->when($post['resultado_selecao'], static function ($q, $v) {
                $q->where('d.resultado_selecao', $v);
            })
            ->when($post['resultado_requisitante'], static function ($q, $v) {
                $q->whereIn('d.resultado_requisitante', preg_replace('/\w/', '\'$0\'', $v));
            })
            ->when($post['antecedentes_criminais'], static function ($q, $v) {
                $q->where('IFNULL(d.antecedentes_criminais, 0)', $v, false);
            })
            ->when($post['restricoes_financeiras'], static function ($q, $v) {
                $q->where('IFNULL(d.restricoes_financeiras, 0)', $v, false);
            })
            ->when($post['resultado_exame_admissional'], static function ($q, $v) {
                $q->where('IFNULL(d.resultado_exame_admissional, 0)', $v, false);
            })
            ->when($post['aprovado'], static function ($q, $v) {
                $q->where('IFNULL(d.aprovado, 0)', $v, false);
            })
            ->groupBy(['a.id', 'd.id']);
        $db = db_connect()
            ->newQuery()
            ->select('s.id, s.candidato, s.telefone, s.email')
            ->select('s.deficiencia, s.fonte_contratacao, s.status')
            ->select('s.data_selecao, s.resultado_selecao, s.data_requisitante, s.resultado_requisitante')
            ->select('s.antecedentes_criminais, s.restricoes_financeiras')
            ->select('s.data_exame_admissional, s.endereco_exame_admissional, s.resultado_exame_admissional')
            ->select('s.nome_status, s.data_admissao, s.id_usuario')
            ->select("IF(s.tipo_modelo NOT IN ('C','D', 'E', 'I', 'F'), (s.soma_resposta * 100 / s.soma_peso), s.aproveitamento1) AS aproveitamento1")
            ->select('s.cargo_funcao, s.aproveitamento2, s.id_candidato')
            ->select('s.observacoes, s.desempenho_perfil')
            ->select("CASE WHEN s.aproveitamento1 BETWEEN 0 AND 20 THEN 'Insuficiente'
                            WHEN s.aproveitamento1 BETWEEN 21 AND 40 THEN 'Fraco'
                            WHEN s.aproveitamento1 BETWEEN 41 AND 60 THEN 'Médio'
                            WHEN s.aproveitamento1 BETWEEN 61 AND 80 THEN 'Bom'
                            WHEN s.aproveitamento1 BETWEEN 81 AND 100 THEN 'Ótimo'
                            END AS aproveitamento1b")
            ->select("CASE WHEN s.aproveitamento2 BETWEEN 0 AND 20 THEN 'Insuficiente'
                            WHEN s.aproveitamento2 BETWEEN 21 AND 40 THEN 'Fraco'
                            WHEN s.aproveitamento2 BETWEEN 41 AND 60 THEN 'Médio'
                            WHEN s.aproveitamento2 BETWEEN 61 AND 80 THEN 'Bom'
                            WHEN s.aproveitamento2 BETWEEN 81 AND 100 THEN 'Ótimo'
                            END AS aproveitamento2b")
            ->select('s.aprovado');
        $sql = $db->fromSubquery($subqueryS, 's')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                ButtonCell::edit(
                    onclick: "documentos('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                    title: 'Gerenciar documentos',
//                    icon: 'file',
                    disabled: !$row->candidato
                ) .
                ButtonCell::delete(
                    onclick: "deleteCandidato('" . url_to('requisicoes_de_pessoal.delete', $row->id_candidato) . "', $row->id_candidato)",
                    title: 'Excluir candidato',
                    disabled: !$row->candidato
                ) .
                (
                $row->observacoes ?
                    ButtonCell::warning(
                        onclick: "editObservacoes('" . url_to('requisicoes_de_pessoal.edit_status', $row->id_candidato) . "')",
                        title: 'Editar observações',
                        text: 'Obs.',
                        disabled: !$row->candidato
                    ) :
                    ButtonCell::call(
                        onclick: "editObservacoes('" . url_to('requisicoes_de_pessoal.edit_status', $row->id_candidato) . "')",
                        title: 'Editar observações',
                        text: 'Obs.',
                        disabled: !$row->candidato
                    )
                ),
                ButtonCell::goTo(
                    href: url_to('requisicoes_de_pessoal.relatorio', $row->id_usuario),
                    title: '',
                    text: $row->candidato,
                    disabled: !$row->id_usuario
                ),
                $row->telefone,
                '<a href="mailto:' . $row->email . '">' . $row->email . '</a>',
                $row->deficiencia,
                $row->fonte_contratacao,
                $row->nome_status,
                $row->data_selecao,
                ButtonCell::edit(
                    onclick: "enviarEmail('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                    title: 'Enviar e-mail',
//                    icon: 'file',
                    disabled: strlen($row->email) == 0
                ),
                $row->resultado_selecao,
                $row->data_requisitante,
                (
                strlen($row->data_requisitante) > 0 ?
                    ButtonCell::edit(
                        onclick: "enviarEmail('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                        title: 'Enviar e-mail',
//                    icon: 'file',
                        disabled: strlen($row->email) == 0
                    ) : ''
                ),
                $row->resultado_requisitante,
                $row->antecedentes_criminais,
                $row->restricoes_financeiras,
                (
                $row->resultado_requisitante === 'Aprovado' ?
                    ButtonCell::edit(
                        onclick: "enviarEmail('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                        title: 'Enviar e-mail',
//                    icon: 'file',
                        disabled: strlen($row->email) == 0
                    ) : ''
                ),
                $row->data_exame_admissional,
                (
                $row->resultado_requisitante === 'Aprovado' ?
                    ButtonCell::edit(
                        onclick: "enviarEmail('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                        title: 'Enviar e-mail',
//                    icon: 'file',
                        disabled: strlen($row->email) == 0
                    ) : ''
                ),
                $row->resultado_exame_admissional,
                (
                $row->aprovado ?
                    ButtonCell::edit(
                        onclick: "desaprovarCandidato('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                        title: 'Candidato contratado',
                        disabled: !$row->candidato
                    ) :
                    ($row->resultado_exame_admissional === 'Não apto' or $row->antecedentes_criminais === 'Antecedentes' ?
                            ButtonCell::edit(
                                onclick: "forcarAprovacaoCandidato('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                                title: 'Contratar candidato',
                                disabled: !$row->candidato
                            ) :
                            ButtonCell::edit(
                                onclick: "aprovarCandidato('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                                title: 'Contratar candidato',
                                disabled: !$row->candidato
                            )
                    )
                )
                ,
                $row->data_admissao,
                (
                strlen($row->data_admissao) > 0 ?
                    ButtonCell::edit(
                        onclick: "enviarEmail('" . url_to('requisicoes_de_pessoal.edit', $row->id_candidato) . "')",
                        title: 'Enviar e-mail',
//                    icon: 'file',
                        disabled: strlen($row->email) == 0
                    ) : ''
                ),
                str_replace('.', ',', round($row->aproveitamento1, 1)) . '%',
                ButtonCell::goTo(
                    href: url_to('requisicoes_de_pessoal.relatorio', $row->id_usuario),
                    title: 'Acessar testes online',
                    text: '<i class="fa fa-list-alt"></i>',
                    disabled: !$row->candidato
                ),
                str_replace('.', ',', round($row->aproveitamento2, 1)) . '%',
                ButtonCell::goTo(
                    href: url_to('requisicoes_de_pessoal.relatorio', $row->id_usuario),
                    title: 'Acessar testes presenciais',
                    text: '<i class="fa fa-list-alt"></i>',
                    disabled: !$row->candidato
                ),
                $row->id_candidato,
                $row->status,
                $row->id_usuario,
                $row->candidato,
                $row->endereco_exame_admissional,
            ];
        }
        $output->data = $data;

        $makeOptions = function ($field, $f = false) use ($subqueryS, $post) {
            $sql = db_connect()->newQuery()->distinct("s.$field")
                ->fromSubquery($subqueryS, 's')
                ->orderBy("s.$field")
                ->get()->getResultArray();
            $data = ['' => $f ? 'Todas' : 'Todos'] + array_column($sql, $field, $field);
            return form_dropdown('', $data, $post[$field]);
        };

        $output->candidatos = $makeOptions('candidato');
        $output->status = $makeOptions('status');
        $output->resultado_selecao = $makeOptions('resultado_selecao');
        $output->resultado_requisitante = $makeOptions('resultado_requisitante');
        $output->antecedentes_criminais = $makeOptions('antecedentes_criminais');
        $output->restricoes_financeiras = $makeOptions('restricoes_financeiras', true);
        $output->resultado_exame_admissional = $makeOptions('resultado_exame_admissional');
        $output->aprovado = $makeOptions('aprovado', true);

        return $this->response->setJSON($output);
    }
}