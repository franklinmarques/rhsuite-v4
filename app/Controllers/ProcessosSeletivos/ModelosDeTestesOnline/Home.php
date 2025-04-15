<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoModeloEntity;
use App\Enums\RecrutamentoModelo\AleatorizacaoEnum;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Libraries\DataTables;
use App\Models\RecrutamentoModeloModel;
use CodeIgniter\HTTP\ResponseInterface;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class Home extends BaseController
{
    public function index(): string
    {
        return view('processos_seletivos/modelos_de_testes_online/home');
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
                $tipo_d, $tipo_i => 'modelos_de_testes_online_texto',
                $tipo_c => 'modelos_de_testes_online_eneagrama',
                $tipo_j => 'modelos_de_testes_online_jung',
                $tipo_o => 'modelos_de_testes_online_lifo',
                $tipo_e => 'modelos_de_testes_online_entrevistas',
                $tipo_f => 'modelos_de_testes_online_preferencias',
                default => 'modelos_de_testes_online_questoes',
            };
            $data[] = [
                $row->nome,
                $row->nome_tipo,
                ButtonCell::edit(
                    onclick: "editTeste('" . url_to('modelos_de_testes_online.edit', $row->id) . "')",
                    title: 'Editar modelo de teste'
                ) .
                ButtonCell::delete(
                    onclick: "deleteTeste('" . url_to('modelos_de_testes_online.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir modelo de teste'
                ) .
                ButtonCell::goTo(
                    href: url_to('modelos_de_testes_online_instrucoes', $row->id),
                    title: 'Editar instruções',
                    text: 'Instruções',
                    icon: 'pencil',
                ) .
                ButtonCell::goTo(
                    href: url_to($questaoLink, $row->id),
                    title: $questaoTitle,
                    text: $questaoText,
                    icon: $questaoIcon,
                ) .
                ButtonCell::print(
                    href: url_to('modelos_de_testes_online.print', $row->id),
                    title: 'Imprimir modelo de teste',
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        if ($data = (new RecrutamentoModeloModel)->select('id, nome, tipo, observacoes, aleatorizacao')->find($id)) {
            $valor_P = AleatorizacaoEnum::PERGUNTAS->value;
            $valor_A = AleatorizacaoEnum::ALTERNATIVAS->value;
            $valor_T = AleatorizacaoEnum::TUDO->value;
            $data->perguntas = in_array($data->aleatorizacao, [$valor_P, $valor_T]) ? $valor_P : null;
            $data->alternativas = in_array($data->aleatorizacao, [$valor_A, $valor_T]) ? $valor_A : null;
            unset($data->aleatorizacao);
            return $this->response->setJSON($data, 'json-unencoded');
        }
        return $this->response->setStatusCode(404)->setJSON('Modelo de teste não encontrado.');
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
    public function print(int $id): void
    {
        $data = ['id' => $id];
        $data['teste'] = db_connect()
            ->table('recrutamento_modelos a')
            ->select('NULL AS id, a.id AS id_modelo, a.tipo, NULL, NULL', false)
            ->select('a.aleatorizacao, NULL AS data_envio, a.nome, a.tipo', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where('a.id', $id)
            ->where('a.id_empresa', session('id_empresa'))
            ->get()
            ->getRow();
        if (empty($data['teste'])) {
            redirect(url_to('/'));
        }

        $tipo = $data['teste']->tipo;

        $perguntas = db_connect()
            ->table('recrutamento_perguntas')
            ->select('id, pergunta, competencia')
            ->where('id_modelo', $data['teste']->id_modelo)
            ->when(in_array($data['teste']->aleatorizacao, [AleatorizacaoEnum::PERGUNTAS->value, AleatorizacaoEnum::TUDO->value]), static function ($qb) {
                $qb->orderBy('', 'RANDOM');
            }, static function ($qb) {
                $qb->orderBy('id', 'asc')->orderBy('competencia', 'asc');
            })
            ->get()->getResult();

        $total = 0;

        foreach ($perguntas as $pergunta) {
            $rows = db_connect()
                ->table('recrutamento_alternativas a')
                ->select('a.id, a.alternativa, a.peso, NULL AS resposta', false)
                ->when($tipo == TipoEnum::PERSONALIDADE_ENEAGRAMA->value, static function ($query) {
                    $query->join('recrutamento_perguntas b', 'b.id_modelo = a.id_modelo');
                }, static function ($query) {
                    $query->join('recrutamento_perguntas b', 'b.id = a.id_pergunta');
                })
                ->where('b.id', $pergunta->id)
                ->when(in_array($data['teste']->aleatorizacao, [AleatorizacaoEnum::ALTERNATIVAS->value, AleatorizacaoEnum::TUDO->value]), static function ($query) {
                    $query->orderBy('', 'RANDOM');
                })
                ->get()
                ->getResult();

            $respostas = '';
            foreach ($rows as $row) {
                $respostas .= '<li><label style="font-weight: normal"> ' . $row->alternativa . '</label></li>';
            }
            $pergunta->alternativas = $respostas;
        }

        if ($tipo == TipoEnum::QUESTOES_DISSERTATIVAS->value) {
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
        $data['perguntas'] = $perguntas;

        $data['teste']->total = round($total, 2);

        $view = view('processos_seletivos/modelos_de_testes_online/pdf', $data);

        $mpdf = new Mpdf;
        $mpdf->setTopMargin(24);
        $mpdf->AddPage('P');
        $mpdf->writeHTML($view);

        $mpdf->Output("Modelo de Teste de Seleção - {$data['teste']->nome}.pdf", 'D');
    }

    public function textoExemplo(int $id): string
    {
        $row = db_connect()->table('recrutamento_perguntas AS a')
            ->select('a.pergunta, b.tipo')
            ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
            ->join('recrutamento_testes c', 'c.id_modelo = b.id')
            ->where('c.id', $id)
            ->whereIn('b.tipo', [TipoEnum::DIGITACAO->value, TipoEnum::INTERPRETACAO->value])
            ->get()->getRow();

        $strTexto = $row ? nl2br($row->pergunta) : '';
        $arrTexto = explode('<br />', $strTexto);
        $baseUrl = base_url('assets/bootstrap/css/bootstrap.min.css');

        $html = "<!DOCTYPE html>
                <html lang='pt-br'>
                    <head> 
                        <link href=\"$baseUrl\" rel='stylesheet'>
                        <title></title>
                    </head>                     
                    <body oncontextmenu='return false' onselectstart='return false' ondragstart='return false'>
                        <div style='font-family: open-sans, sans-serif; text-align: justify;'>";
        foreach ($arrTexto as $texto) {
            $html .= empty(trim($texto)) ? '<br/>' : "<div style='text-indent: 23px;'>" . $texto . '</div>';
        }
        $html .= '</div>
                    </body>
                </html>';

        return $html;
    }
}
