<?php

namespace App\Controllers\ProcessosSeletivos;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoModeloEntity;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Libraries\DataTables;
use App\Models\RecrutamentoModeloModel;
use CodeIgniter\HTTP\ResponseInterface;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class ModelosDeTesteOnline extends BaseController
{
    public function index(): string
    {
        return view('processos_seletivos/modelos_de_teste_online', [
            'tipos' => TipoEnum::dropdown(),
        ]);
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('recrutamento_modelos')
            ->select('nome')
            ->select(TipoEnum::dbCase('tipo', 'nome_tipo'))
            ->select('id, tipo')
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $tipo_d = TipoEnum::DIGITACAO->value;
        $tipo_i = TipoEnum::INTERPRETACAO->value;
        $tipo_c = TipoEnum::PERSONALIDADE_ENEAGRAMA->value;
        $tipo_j = TipoEnum::PERSONALIDADE_JUNG->value;
        $tipo_o = TipoEnum::PERSONALIDADE_ESTILOS_LIFO->value;
        $tipo_e = TipoEnum::QUESTOES_DISSERTATIVAS->value;
        $tipo_f = TipoEnum::PREFERENCIA_CEREBRAL_E_PERFIL_COMPORTAMENTAL->value;
        foreach ($output->data as $row) {
            $questaoText = in_array($row->tipo, [$tipo_d, $tipo_i]) ? 'Texto&emsp;&emsp;' : 'Questões';
            $questaoTitle = in_array($row->tipo, [$tipo_d, $tipo_i]) ? 'Editar texto' : 'Listar questões';
            $questaoIcon = in_array($row->tipo, [$tipo_d, $tipo_i]) ? 'pencil' : 'list';
            $questaoLink = match ($row->tipo) {
                $tipo_d, $tipo_i => 'recrutamento.questoes.texto',
                $tipo_c => 'recrutamento.questoes.eneagrama',
                $tipo_j => 'recrutamento.questoes.jung',
                $tipo_o => 'recrutamento.questoes.lifo',
                $tipo_e => 'recrutamento.questoes.entrevistas',
                $tipo_f => 'recrutamento.questoes.preferencias',
                default => 'recrutamento.questoes',
            };
            $data[] = [
                $row->nome,
                $row->nome_tipo,
                ActionCell::edit(
                    onclick: "editTeste('" . url_to('processos_seletivos.modelos_de_teste.edit', $row->id) . "')",
                    title: 'Editar teste'
                ) .
                ActionCell::delete(
                    onclick: "deleteTeste('" . url_to('processos_seletivos.modelos_de_teste.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir teste'
                ) .
                ActionCell::goTo(
                    href: url_to('recrutamento.questoes.instrucoes', $row->id),
                    title: 'Editar instruções',
                    text: 'Instruções',
                    icon: 'pencil',
                ) .
                ActionCell::goTo(
                    href: url_to($questaoLink, $row->id),
                    title: $questaoTitle,
                    text: $questaoText,
                    icon: $questaoIcon,
                ) .
                ActionCell::print(
                    href: url_to('recrutamento.questoes.imprimir', $row->id),
                    title: 'Imprimir modelo de teste',
                    text: 'Modelo de teste',
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new RecrutamentoModeloModel, $id, 'Modelo de teste não encontrado.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new RecrutamentoModeloModel, new RecrutamentoModeloEntity, 'Modelo de teste criado com sucesso!');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RecrutamentoModeloModel, $id, 'Modelo de teste atualizado com sucesso!', 'Modelo de teste não encontrado.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RecrutamentoModeloModel, $id, 'Modelo de teste excluído com sucesso!');
    }

    /**
     * @throws MpdfException
     */
    public function print(): string
    {
        $id = $this->request->getGet('id');
        $db = db_connect();
        $empresa = $db
            ->table('usuarios')
            ->select('id, foto, foto_descricao')
            ->where('id', session('id_empresa'))
            ->get()
            ->getRow();
        $sql = "SELECT null AS id,
                       a.id AS id_modelo,
                       a.tipo,
                       null,
                       null,
                       a.aleatorizacao,
                       null AS data_envio,
                       a.nome,
                       a.tipo,
                       NULL AS instrucoes,
                       NULL AS minutos_duracao,
                       NULL AS titulo
                FROM recrutamento_modelos a
                INNER JOIN usuarios b ON
                           b.id = a.id_empresa
                WHERE b.id = '$empresa->id' AND 
                      a.id = '$id'";
        $data['teste'] = db_connect()->query($sql)->getRow();
        if (empty($data['teste'])) {
            redirect(url_to('/'));
        }

        $tipo = $data['teste']->tipo;

        $db->transBegin();

        $qb = $db
            ->table('recrutamento_perguntas')
            ->select('id, pergunta, competencia')
            ->where('id_modelo', $data['teste']->id_modelo);
        if ($data['teste']->aleatorizacao === 'P' or $data['teste']->aleatorizacao === 'T') {
            $qb->orderBy('rand()');
        } else {
            $qb->orderBy('id', 'asc')
                ->orderBy('competencia', 'asc');
        }
        $perguntas = $qb
            ->get()
            ->getResult();

        $total = 0;

        foreach ($perguntas as $pergunta) {
            if ($tipo != 'C') {
                $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           NULL AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id = a.id_pergunta
                    WHERE b.id = '$pergunta->id'";
            } else {
                $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           NULL AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id_modelo = a.id_modelo
                    WHERE b.id = '$pergunta->id'";
            }
            if ($data['teste']->aleatorizacao === 'A' or $data['teste']->aleatorizacao === 'T') {
                $sql .= ' ORDER BY RAND()';
            }

            $rows = $db->query($sql)->getResult();

            $respostas = '';
            foreach ($rows as $row) {
                $respostas .= '<li><label style="font-weight: normal"> ' . $row->alternativa . '</label></li>';
            }
            $pergunta->alternativas = $respostas;
        }

        if ($tipo == 'E') {
            $competencia = null;
            $k = -1;
            $data['competencias'] = [];
            foreach ($perguntas as $pergunta) {
                if ($pergunta->competencia != $competencia) {
                    $competencia = $pergunta->competencia;
                    $k++;
                }
                $data['competencias'][$k][] = $pergunta;
            }
        }
        $data['empresa'] = $empresa;
        $data['perguntas'] = $perguntas;

        $data['teste']->total = round($total, 2);
        $data['tempo_restante'] = $data['teste']->minutos_duracao;

        $view = view('recrutamento_exame_pdf', $data);

        $mpdf = new Mpdf;
        $mpdf->setTopMargin(24);
        $mpdf->AddPage('P');
        $mpdf->writeHTML($view);

        return $mpdf->Output("Modelo de Teste de Seleção - {$data['teste']->nome}.pdf", 'D');
    }
}
