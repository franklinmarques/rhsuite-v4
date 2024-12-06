<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoPerguntaEntity;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Enums\RecrutamentoPergunta\TipoRespostaEnum;
use App\Libraries\DataTables;
use App\Models\RecrutamentoModeloModel;
use App\Models\RecrutamentoPerguntaModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Entrevistas extends BaseController
{
    public function index(int $idModelo): string
    {
        $data = db_connect()
            ->table('recrutamento_modelos a')
            ->select('a.id AS idModelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $idModelo)
            ->where('a.tipo', TipoEnum::QUESTOES_DISSERTATIVAS->value)
            ->get()
            ->getRowArray();
        if (!$data) {
            throw new PageNotFoundException('Modelo de teste não encontrado.');
        }
        return view('processos_seletivos/modelos_de_testes_online/entrevistas', $data);
    }

    public function list(int $idModelo): ResponseInterface
    {
        $sql = db_connect()
            ->table('recrutamento_perguntas')
            ->select('competencia, pergunta, tipo_eneagrama, id_modelo')
            ->where('id_modelo', $idModelo)
            ->orderBy('id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $competencia = null;
        $index = (int)$this->request->getPost('start');
        foreach ($output->data as $row) {
            if ($row->competencia !== $competencia) {
                $competencia = $row->competencia;
                $index++;
            }
            $data[] = [
                $index,
                $row->competencia,
                $row->pergunta,
                ActionCell::edit(
                    onclick: "editQuestao('" . url_to('modelos_de_testes_online_entrevistas.edit', $row->id_modelo, $row->competencia) . "')",
                    title: 'Editar questão dissertativa',
                ) .
                ActionCell::delete(
                    onclick: "deleteQuestao('" . url_to('modelos_de_testes_online_entrevistas.delete', $row->id_modelo, $row->competencia) . "', '$index')",
                    title: 'Excluir questão dissertativa'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function new(): ResponseInterface
    {
        return $this->response->setJSON([
            'cargos' => form_dropdown('', $this->getCargos()),
        ]);
    }

    public function edit(int $idModelo, ?string $competencia = null): ResponseInterface
    {
        $data = db_connect()
            ->table('recrutamento_perguntas AS a')
            ->select('a.id_modelo, a.tipo_resposta, a.competencia')
            ->select('c.id_cargo, b.id_funcao, a.id_competencia')
            ->join('competencias b', 'b.id = a.id_competencia OR b.nome = a.competencia', 'left')
            ->join('empresa_funcoes c', 'c.id = b.id_funcao', 'left')
            ->where('a.id_modelo', $idModelo)
            ->where('a.competencia', $competencia)
            ->get()
            ->getRow();
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON('Competência não encontrada.');
        }
        $data->cargos = form_dropdown('', $this->getCargos(), $data->id_cargo);
        $data->funcoes = form_dropdown('', $this->getFuncoes($data->id_cargo), $data->id_funcao);
        $data->competencias = form_dropdown('', $this->getCompetencias($data->id_funcao), $data->id_competencia);
        $data->perguntas = db_connect()
            ->table('recrutamento_perguntas')
            ->select('id, pergunta')
            ->where('id_modelo', $idModelo)
            ->where('competencia', $competencia)
            ->get()
            ->getResult();
        return $this->response->setJSON($data);
    }

    public function filtrarCompetencias(): ResponseInterface
    {
        $cargos = $this->getCargos();
        $idCargo = $this->request->getGet('cargo');

        $funcoes = $this->getFuncoes($idCargo);
        $idFuncao = $this->request->getGet('funcao');

        $competencias = $this->getCompetencias($idFuncao);
        $idCompetencia = $this->request->getGet('competencia');

        return $this->response->setJSON([
            'cargos' => form_dropdown('', $cargos, $idCargo),
            'funcoes' => form_dropdown('', $funcoes, $idFuncao),
            'competencias' => form_dropdown('', $competencias, $idCompetencia),
            'competencia' => strlen($idCompetencia) > 0 ? ($competencias[$idCompetencia] ?? null) : null,
        ]);
    }

    private function getCargos(): array
    {
        $cargos = db_connect()
            ->table('empresa_cargos')
            ->select('id, nome')
            ->where('id_empresa', session('id_empresa'))
            ->orderBy('nome')
            ->get()
            ->getResultArray();
        return ['' => 'selecione... '] + array_column($cargos, 'nome', 'id');
    }

    private function getFuncoes($idCargo): array
    {
        $funcoes = db_connect()
            ->table('empresa_funcoes')
            ->select('id, nome')
            ->where('id_cargo', $idCargo)
            ->orderBy('nome')
            ->get()
            ->getResultArray();
        return ['' => 'selecione... '] + array_column($funcoes, 'nome', 'id');
    }

    private function getCompetencias($idFuncao): array
    {
        $competencias = db_connect()
            ->table('competencias')
            ->select('id, nome')
            ->where('id_empresa', session('id_empresa'))
            ->where('id_funcao', $idFuncao)
            ->orderBy('nome')
            ->get()
            ->getResultArray();
        return ['' => 'selecione... '] + array_column($competencias, 'nome', 'id');
    }

    public function create(int $idModelo): ResponseInterface
    {
        if (!($modelo = (new RecrutamentoModeloModel)->find($idModelo))) {
            return $this->response->setStatusCode(404)->setJSON('Modelo de teste não encontrado.');
        }

        $idCompetencia = $this->request->getPost('id_competencia');
        $competencia = $this->request->getPost('competencia');
        $perguntas = $this->request->getPost('pergunta');

        $data = [];
        foreach ($perguntas as $pergunta) {
            if (strlen($pergunta) == 0) {
                continue;
            }
            $perguntaEntity = new RecrutamentoPerguntaEntity;
            $perguntaEntity->id_modelo = $modelo->id;
            $perguntaEntity->pergunta = $pergunta;
            $perguntaEntity->tipo_resposta = TipoRespostaEnum::ABERTA->value;
            $perguntaEntity->id_competencia = $idCompetencia ?: null;
            $perguntaEntity->competencia = $competencia ?: null;
            $data[] = $perguntaEntity;
        }
        try {
            $perguntaModel = new RecrutamentoPerguntaModel;
            $db = db_connect();
            $db->transBegin();
            $perguntaModel->insertBatch($data);
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(422)->setJSON($perguntaModel->errors());
            }
            $db->transCommit();
            return $this->response->setStatusCode(201)->setJSON(['message' => 'Questões criadas com sucesso!']);
        } catch (ReflectionException $e) {
            return $this->response->setStatusCode(500)->setJSON($e->getMessage());
        }
    }

    public function update(int $idModelo): ResponseInterface
    {
        if (!($modelo = (new RecrutamentoModeloModel)->find($idModelo))) {
            return $this->response->setStatusCode(404)->setJSON('Modelo de teste não encontrado.');
        }

        $ids = $this->request->getPost('id');
        $idCompetencia = $this->request->getPost('id_competencia');
        $competencia = $this->request->getPost('competencia');
        $perguntas = $this->request->getPost('pergunta');

        $data = [];
        foreach ($perguntas as $k => $pergunta) {
            if (strlen($pergunta) == 0) {
                continue;
            }
            $perguntaEntity = new RecrutamentoPerguntaEntity;
            $perguntaEntity->id = $ids[$k];
            $perguntaEntity->id_modelo = $modelo->id;
            $perguntaEntity->pergunta = $pergunta;
            $perguntaEntity->tipo_resposta = TipoRespostaEnum::ABERTA->value;
            $perguntaEntity->id_competencia = $idCompetencia ?: null;
            $perguntaEntity->competencia = $competencia ?: null;
            $data[] = $perguntaEntity;
        }

        try {
            $perguntaModel = new RecrutamentoPerguntaModel;
            $db = db_connect();
            $db->transBegin();
            $perguntaModel->updateBatch($data, 'id');
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(422)->setJSON($perguntaModel->errors());
            }
            $db->transCommit();
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Questões atualizadas com sucesso!']);
        } catch (ReflectionException $e) {
            return $this->response->setStatusCode(500)->setJSON($e->getMessage());
        }
    }

    public function delete(int $idModelo, ?string $competencia = null): ResponseInterface
    {
        try {
            $perguntaModel = new RecrutamentoPerguntaModel;
            $db = db_connect();
            $db->transBegin();
            $perguntaModel->where(['id_modelo' => $idModelo, 'competencia' => $competencia])->delete();
            if (!$db->transStatus()) {
                $db->transRollback();
                return $this->response->setStatusCode(422)->setJSON($perguntaModel->errors());
            }
            $db->transCommit();
            if ($db->affectedRows()) {
                return $this->response->setStatusCode(200)->setJSON(['message' => 'Questões excluídas com sucesso!']);
            }
            return $this->response->setStatusCode(204);
        } catch (DatabaseException $e) {
            return $this->response->setStatusCode(500)->setJSON($e->getMessage());
        }
    }
}
