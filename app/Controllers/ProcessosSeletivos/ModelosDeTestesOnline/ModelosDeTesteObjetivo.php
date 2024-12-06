<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoModeloEntity;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Libraries\DataTables;
use App\Models\RecrutamentoModeloModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class ModelosDeTesteObjetivo extends BaseController
{
    public function index(int $id): string
    {
        if (!$modelo = (new RecrutamentoModeloModel)->find($id)) {
            throw new PageNotFoundException('Modelo de teste não encontrado.');
        }
        return view('processos_seletivos/modelos_de_teste_objetivo', [
            'id_modelo' => $modelo->id,
            'tipo' => $modelo->tipo,
            'modelo' => $modelo->nome,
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
}
