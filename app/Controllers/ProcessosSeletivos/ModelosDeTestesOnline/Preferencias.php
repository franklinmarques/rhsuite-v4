<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoAlternativaEntity;
use App\Entities\RecrutamentoPerguntaEntity;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Enums\RecrutamentoModeloPreferencia\IndiceEnum;
use App\Enums\RecrutamentoPergunta\TipoRespostaEnum;
use App\Libraries\DataTables;
use App\Models\RecrutamentoAlternativaModel;
use App\Models\RecrutamentoModeloModel;
use App\Models\RecrutamentoPerguntaModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;
use ReflectionException;

class Preferencias extends BaseController
{
    public function index(int $idModelo): string
    {
        $data = db_connect()
            ->table('recrutamento_modelos')
            ->select('id AS idModelo, nome AS modelo, tipo')
            ->where('id', $idModelo)
            ->where('tipo', TipoEnum::PREFERENCIA_CEREBRAL_E_PERFIL_COMPORTAMENTAL->value)
            ->get()
            ->getRowArray();
        if (!$data) {
            throw new PageNotFoundException('Modelo de teste não encontrado.');
        }
        return view('processos_seletivos/modelos_de_testes_online/preferencias', $data);
    }

    public function list(int $idModelo): ResponseInterface
    {
        $sql = db_connect()->table('recrutamento_perguntas a')
            ->select('a.pergunta')
            ->select(IndiceEnum::dbCase('c.peso'))
            ->select('c.alternativa, a.id')
            ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
            ->join('recrutamento_alternativas c', 'c.id_pergunta = a.id', 'left')
            ->where('a.id_modelo', $idModelo)
            ->where('b.tipo', TipoEnum::PREFERENCIA_CEREBRAL_E_PERFIL_COMPORTAMENTAL->value)
            ->orderBy('a.id')
            ->orderBy('c.id')
            ->getCompiledSelect();
        $output = (new DataTables(['search' => ['pergunta', 'alternativa']]))->query($sql);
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
                $row->peso,
                $row->alternativa,
                ButtonCell::edit(
                    onclick: "editQuestao('" . url_to('modelos_de_testes_online_preferencias.edit', $row->id) . "')",
                    title: 'Editar questão dissertativa'
                ) .
                ButtonCell::delete(
                    onclick: "deleteQuestao('" . url_to('modelos_de_testes_online_preferencias.delete', $row->id) . "', '$index')",
                    title: 'Excluir questão dissertativa'
                )
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        if (!($data = (new RecrutamentoPerguntaModel)->select('id, pergunta, tipo_resposta')->find($id))) {
            return $this->response->setStatusCode(404)->setJSON('Questão não encontrada.');
        }
        $data->alternativas = (new RecrutamentoAlternativaModel)
            ->select('id, alternativa, peso')
            ->where('id_pergunta', $id)
            ->orderBy('id')
            ->findAll(4);
        return $this->response->setJSON($data, 'json-unencoded');
    }

    public function create(int $idModelo): ResponseInterface
    {
        if (!($modelo = (new RecrutamentoModeloModel)->find($idModelo))) {
            return $this->response->setStatusCode(404)->setJSON('Modelo de teste de seleção não encontrado.');
        }
        $pergunta = new RecrutamentoPerguntaEntity($this->request->getPost());
        $pergunta->id_modelo = $idModelo;
        $pergunta->tipo_resposta = TipoRespostaEnum::UNICA_ESCOLHA->value;

        $db = db_connect();
        try {
            $db->transException(true)->transBegin();
            $perguntaModel = new RecrutamentoPerguntaModel;
            $idPergunta = $perguntaModel->insert($pergunta);
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(422)->setJSON($perguntaModel->errors());
            }

            $alternativas = array_filter($this->request->getPost('alternativa'));
            $pesos = $this->request->getPost('peso');

            $alternativaModel = new RecrutamentoAlternativaModel;
            foreach ($alternativas as $k => $alternativa) {
                $alternativaEntity = new RecrutamentoAlternativaEntity;
                $alternativaEntity->id_modelo = $idModelo;
                $alternativaEntity->id_pergunta = $idPergunta;
                $alternativaEntity->alternativa = $alternativa;
                $alternativaEntity->peso = $pesos[$k];
                $alternativaModel->insert($alternativaEntity);
                if (!$db->transStatus()) {
                    $db->transRollback();
                    return $this->response->setStatusCode(422)->setJSON($alternativaModel->errors());
                }
            }
            $db->transCommit();
            return $this->response->setStatusCode(201)->setJSON(['message' => 'Questão criada com sucesso!']);
        } catch (ReflectionException $e) {
            return $this->response->setStatusCode(500)->setJSON(['message' => $e->getMessage()]);
        }
    }

    /**
     * @throws Exception
     */
    public function update(int $id): ResponseInterface
    {
        $perguntaModel = new RecrutamentoPerguntaModel;
        if (!($pergunta = $perguntaModel->find($id))) {
            return $this->response->setStatusCode(404)->setJSON('Questão não encontrado.');
        }
        $modelo = $pergunta->modelo;
        $pergunta->fill($this->request->getRawInput());
        $pergunta->tipo_resposta = TipoRespostaEnum::UNICA_ESCOLHA->value;

        $db = db_connect();
        try {
            $db->transException(true)->transBegin();
            $perguntaModel->update($id, $pergunta);

            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(422)->setJSON($perguntaModel->errors());
            }

            $idAlternativas = $this->request->getRawInputVar('id_alternativa');
            $alternativas = $this->request->getRawInputVar('alternativa');
            $pesos = $this->request->getRawInputVar('peso');

            $alternativaModel = new RecrutamentoAlternativaModel;
            foreach ($alternativas as $k => $alternativa) {
                if ($alternativa) {
                    $alternativaEntity = array_key_exists($k, $idAlternativas) ? $alternativaModel->find($idAlternativas[$k]) : null;
                    if (is_null($alternativaEntity)) {
                        $alternativaEntity = new RecrutamentoAlternativaEntity;
                        $alternativaEntity->id_modelo = $modelo->id;
                        $alternativaEntity->id_pergunta = $pergunta->id;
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

    public function delete(int $id): ResponseInterface
    {
        $alternativaModel = new RecrutamentoAlternativaModel;
        $perguntaModel = new RecrutamentoPerguntaModel;
        $db = db_connect();
        try {
            $db->transBegin();
            $alternativaModel->where('id_pergunta', $id)->delete();
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(400)->setJSON($alternativaModel->errors());
            }
            $perguntaModel->delete($id);
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(400)->setJSON($perguntaModel->errors());
            }
            $db->transCommit();
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Questão excluída com sucesso!']);
        } catch (DatabaseException $e) {
            return $this->response->setStatusCode(500)->setJSON(['message' => $e->getMessage()]);
        }
    }
}
