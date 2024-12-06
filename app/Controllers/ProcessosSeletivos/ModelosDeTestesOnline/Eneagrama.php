<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoAlternativaEntity;
use App\Entities\RecrutamentoPerguntaEntity;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Libraries\DataTables;
use App\Models\RecrutamentoAlternativaModel;
use App\Models\RecrutamentoModeloModel;
use App\Models\RecrutamentoPerguntaModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Eneagrama extends BaseController
{
    public function index(int $idModelo): string
    {
        $data = db_connect()
            ->table('recrutamento_modelos a')
            ->select('a.id AS idModelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $idModelo)
            ->where('a.tipo', TipoEnum::PERSONALIDADE_ENEAGRAMA->value)
            ->get()
            ->getRowArray();
        if (!$data) {
            throw new PageNotFoundException('Modelo de teste não encontrado.');
        }
        return view('processos_seletivos/modelos_de_testes_online/eneagrama', $data);
    }

    public function listPerguntas(int $idModelo): ResponseInterface
    {
        $sql = db_connect()->table('recrutamento_perguntas')
            ->select('pergunta, id, tipo_eneagrama')
            ->where('id_modelo', $idModelo)
            ->orderBy('id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $idPergunta = null;
        $index = (int)$this->request->getPost('start');
        foreach ($output->data as $row) {
            if ($row->id !== $idPergunta) {
                $idPergunta = $row->id;
                $index++;
            }
            $data[] = [
                $index,
                $row->pergunta,
                ActionCell::edit(
                    onclick: "editPergunta('" . url_to('modelos_de_testes_online_eneagrama.edit_pergunta', $row->id) . "')",
                    title: 'Editar pergunta'
                ) .
                ActionCell::delete(
                    onclick: "deletePergunta('" . url_to('modelos_de_testes_online_eneagrama.delete_pergunta', $row->id) . "', '$index')",
                    title: 'Excluir pergunta'
                )
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function listRespostas(int $idModelo): ResponseInterface
    {
        $sql = db_connect()->table('recrutamento_alternativas AS a')
            ->select('a.alternativa, a.peso, a.id')
            ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
            ->where('a.id_modelo', $idModelo)
            ->where('a.id_pergunta IS NULL')
            ->groupBy('a.id')
            ->limit(6)
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->alternativa,
                $row->peso
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function editPergunta(int $id): ResponseInterface
    {
        return $this->baseEdit(new RecrutamentoPerguntaModel, $id, 'Pergunta não encontrada.');
    }

    public function createPergunta(int $idModelo): ResponseInterface
    {
        $pergunta = new RecrutamentoPerguntaEntity($this->request->getPost());
        $pergunta->id_modelo = $idModelo;
        return $this->baseCreate(new RecrutamentoPerguntaModel, $pergunta, 'Pergunta criada com sucesso!');
    }

    public function updatePergunta(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RecrutamentoPerguntaModel, $id, 'Pergunta atualizada com sucesso!', 'Pergunta não encontrada.');
    }

    public function deletePergunta(int $id): ResponseInterface
    {
        return $this->baseDelete(new RecrutamentoPerguntaModel, $id, 'Pergunta excluída com sucesso!');
    }

    public function editRespostas(int $idModelo): ResponseInterface
    {
        if (!(new RecrutamentoModeloModel)->find($idModelo)) {
            return $this->response->setStatusCode(404)->setJSON('Modelo não encontrado.');
        }
        $data = (new RecrutamentoAlternativaModel)
            ->select('id, alternativa, peso')
            ->where('id_modelo', $idModelo)
            ->where('id_pergunta IS NULL')
            ->orderBy('id')
            ->findAll(6);
        return $this->response->setJSON($data, 'json-unencoded');
    }

    public function saveRespostas(int $idModelo): ResponseInterface
    {
        if (!(new RecrutamentoModeloModel)->find($idModelo)) {
            return $this->response->setStatusCode(404)->setJSON('Modelo de teste não encontrado.');
        }
        $idAlternativas = $this->request->getPost('id_alternativa');
        $alternativas = $this->request->getPost('alternativa');
        $pesos = $this->request->getPost('peso');

        $db = db_connect();
        try {
            $db->transException(true)->transBegin();
            $alternativaModel = new RecrutamentoAlternativaModel;
            foreach ($alternativas as $k => $alternativa) {
                if ($alternativa) {
                    $alternativaEntity = array_key_exists($k, $idAlternativas) ? $alternativaModel->find($idAlternativas[$k]) : null;
                    if (is_null($alternativaEntity)) {
                        $alternativaEntity = new RecrutamentoAlternativaEntity;
                        $alternativaEntity->id_modelo = $idModelo;
                        $alternativaEntity->id_pergunta = null;
                    }
                    $alternativaEntity->alternativa = $alternativa;
                    $alternativaEntity->peso = $pesos[$k];
                    $alternativaModel->save($alternativaEntity);
                } elseif (array_key_exists($k, $idAlternativas)) {
                    $alternativaModel->delete($idAlternativas[$k]);
                }
                if (!$db->transStatus()) {
                    $db->transRollback();
                    return $this->response->setStatusCode(422)->setJSON($alternativaModel->errors());
                }
            }

            $db->transCommit();
            return $this->response->setStatusCode(201)->setJSON(['message' => 'Questão atualizada com sucesso!']);
        } catch (ReflectionException|DatabaseException $e) {
            return $this->response->setStatusCode(500)->setJSON(['message' => $e->getMessage()]);
        }
    }
}
