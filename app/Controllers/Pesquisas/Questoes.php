<?php

namespace App\Controllers\Pesquisas;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Enums\PesquisaTipoEnum;
use App\Libraries\DataTables;
use App\Models\PesquisaCategoriaModel;
use App\Models\PesquisaModeloModel;
use App\Models\PesquisaPerguntaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;
use ReflectionException;

class Questoes extends BaseController
{
    /**
     * @throws Exception
     */
    public function index(int $idModelo): string
    {
        $modelo = (new PesquisaModeloModel)->find($idModelo);
        if ($modelo == null) {
            throw new Exception('Modelo de pesquisa não encontrado.', 404);
        }
        if ($modelo->exclusao_bloqueada) {
            throw new Exception("Acesso negado para o modelo de pesquisa \"$modelo->nome\".", 403);
        }
        return view('pesquisas/questoes', ['modelo' => $modelo]);
    }

    public function list(int $idModelo): ResponseInterface
    {
        $sql = db_connect()
            ->table('pesquisa_modelos a')
            ->select('b.categoria, c.id, c.pergunta, b.id AS id_categoria, a.exclusao_bloqueada', false)
            ->join('pesquisa_categorias b', 'b.id_modelo = a.id', 'left')
            ->join('pesquisa_perguntas c', 'c.id_modelo = a.id AND b.id = c.id_categoria', 'left')
            ->where('a.id', $idModelo)
            ->groupBy('a.id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->categoria,
                ActionCell::edit(
                    onclick: "editCategoria('" . url_to('pesquisas.questoes.edit_categoria', $row->id_categoria) . "')",
                    title: 'Editar categoria'
                ) .
                ActionCell::delete(
                    onclick: "deleteCategoria('" . url_to('pesquisas.questoes.delete_categoria', $row->id_categoria) . "', '$row->categoria')",
                    title: 'Excluir categoria'
                ),
                $row->pergunta,
                ActionCell::edit(
                    onclick: "editPergunta('" . url_to('pesquisas.questoes.edit', $row->id) . "')",
                    title: 'Editar pergunta',
                    disabled: is_null($row->id)
                ) .
                ActionCell::delete(
                    onclick: "deletePergunta('" . url_to('pesquisas.questoes.delete', $row->id) . "', '$row->pergunta')",
                    title: 'Excluir pergunta',
                    disabled: is_null($row->id)
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function listRespostas(int $idModelo): ResponseInterface
    {
        $sql = db_connect()
            ->table('pesquisa_alternativas a')
            ->select('a.alternativa, a.peso')
            ->join('pesquisa_modelos b', 'b.id = a.id_modelo')
            ->join('pesquisa_perguntas c', 'c.id = a.id_pergunta', 'left')
            ->where('b.id', $idModelo)
            ->groupBy('a.id')
            ->limit(6)
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->alternativa,
                $row->peso,
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function new(int $idModelo): ResponseInterface
    {
        return $this->response->setJSON(['categorias' => $this->getCategorias($idModelo)]);
    }

    public function edit(int $id): ResponseInterface
    {
        if ($data = (new PesquisaPerguntaModel)->find($id)) {
            $data->categorias = $this->getCategorias($data->id_modelo, $data->id_categoria);
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Questão não encontrada');
    }

    private function getCategorias(int $idModelo, int $idCategoria = null): string
    {
        $tipo = PesquisaTipoEnum::CLIMA->value;
        $categorias = db_connect()
            ->table('pesquisa_categorias a')
            ->select('a.id, a.categoria')
            ->join('pesquisa_modelos b', "b.id = a.id_modelo AND b.tipo = '$tipo'")
            ->where('b.id', $idModelo)
            ->where('b.id_empresa', session('id_empresa'))
            ->get()
            ->getResultArray();
        $data = ['' => 'selecione...'];
        $data = $data + array_column($categorias, 'categoria', 'id');
        return form_dropdown('', $data, $idCategoria);
    }

    public function editCategoria(int $idCategoria): ResponseInterface
    {
        return $this->baseEdit(new PesquisaCategoriaModel, $idCategoria, 'Categoria não encontrada.');
    }

    public function editRespostas(int $idModelo): ResponseInterface
    {
        $data = db_connect()
            ->table('pesquisa_alternativas a')
            ->select('a.id, a.alternativa, a.peso')
            ->join('pesquisa_modelos b', 'b.id = a.id_modelo')
            ->where('b.id', $idModelo)
            ->where('b.id_empresa', session('id_empresa'))
            ->get(6)
            ->getResult();
        return $this->response->setJSON($data);
    }

    public function create(int $idModelo)
    {

    }

    public function createCategoria(int $idModelo)
    {

    }

    /**
     * @throws ReflectionException
     */
    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new PesquisaPerguntaModel, $id, 'Pergunta atualizada com sucesso!', 'Pergunta não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function updateCategoria(int $id): ResponseInterface
    {
        return $this->baseUpdate(new PesquisaCategoriaModel, $id, 'Categoria atualizada com sucesso!', 'Categoria não encontrada.');
    }

    public function saveRespostas(int $idModelo)
    {

    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new PesquisaPerguntaModel, $id, 'Pergunta excluída com sucesso!');
    }

    public function deleteCategoria(int $id): ResponseInterface
    {
        $db = db_connect();
        $db->transStart();
        $db->table('pesquisa_modelos')->delete(['id_categoria' => $id]);
        $db->table('pesquisa_categorias')->delete(['id' => $id]);
        $db->transComplete();
        if (!$db->transStatus()) {
            return $this->response->setStatusCode(400);
        }
        if ($db->affectedRows()) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Categoria excluída com sucesso!']);
        }
        return $this->response->setStatusCode(204);
    }
}
