<?php

namespace App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato;

use App\Controllers\BaseController;
use App\Entities\RecrutamentoExperienciaProfissionalEntity;
use App\Models\RecrutamentoExperienciaProfissionalModel;
use CodeIgniter\HTTP\ResponseInterface;

class HistoricoProfissional extends BaseController
{
    public static function index(int $idUsuario): array
    {
        $expProfissionais = (new RecrutamentoExperienciaProfissionalModel)
            ->where('id_usuario', $idUsuario)
            ->orderBy('data_entrada', 'desc')
            ->orderBy('data_saida', 'desc')
            ->findAll(7);
        $expProfissionalEntity = new RecrutamentoExperienciaProfissionalEntity;
        $expProfissionalEntity->id_usuario = $idUsuario;
        return array_pad($expProfissionais, 7, $expProfissionalEntity);
    }

    public function save(int $idUsuario)
    {
        $rows = $this->request->getPost();
        unset($rows['id_usuario'], $rows['previous_url']);

        $arrId = array_filter($rows['id']);

        $this->db->trans_start();

        if ($arrId) {
            $this->db
                ->where('id_usuario', $idUsuario)
                ->where_not_in('id', $arrId)
                ->delete('recrutamento_experiencias_profissionais');
        }

        $arrData = [];
        foreach ($rows as $column => $values) {
            foreach ($values as $row => $value) {
                $arrData[$row][$column] = $value;
            }
        }

        foreach ($arrData as $data) {
            if (strlen($data['instituicao']) == 0) {
                continue;
            }
            if (empty($data['data_entrada'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'A data de entrada é obrigatória', 'redireciona' => 0, 'pagina' => '']));
            }
            if (empty($data['cargo_entrada'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O cargo de entrada é obrigatório', 'redireciona' => 0, 'pagina' => '']));
            }
            if (empty($data['salario_entrada'])) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O salário de entrada é obrigatório', 'redireciona' => 0, 'pagina' => '']));
            }

            $data['id_usuario'] = $idUsuario;
            $data['data_entrada'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_entrada'])));
            if ($data['data_saida']) {
                $data['data_saida'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_saida'])));
            } else {
                $data['data_saida'] = null;
            }
            if (strlen($data['cargo_saida']) == 0) {
                $data['cargo_saida'] = null;
            }
            $data['salario_entrada'] = str_replace(['.', ','], ['', '.'], $data['salario_entrada']);
            if ($data['salario_saida']) {
                $data['salario_saida'] = str_replace(['.', ','], ['', '.'], $data['salario_saida']);
            } else {
                $data['salario_saida'] = null;
            }
            if (strlen($data['motivo_saida']) == 0) {
                $data['motivo_saida'] = null;
            }
            if (strlen($data['realizacoes']) == 0) {
                $data['realizacoes'] = null;
            }

            if ($data['id']) {
                $this->db->update('recrutamento_experiencias_profissionais', $data, ['id' => $data['id']]);
            } else {
                $this->db->insert('recrutamento_experiencias_profissionais', $data);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao cadastrar histórico profissional do candidato, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Senha atualizada com sucesso!']);
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RecrutamentoExperienciaProfissionalModel, $id, 'Histórico profissional excluído com sucesso!', 'Histórico profissional não encontrado.');
    }
}