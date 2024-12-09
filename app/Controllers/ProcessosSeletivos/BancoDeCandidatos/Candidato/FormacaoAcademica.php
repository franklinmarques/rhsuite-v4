<?php

namespace App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato;

use App\Controllers\BaseController;
use App\Entities\RecrutamentoFormacaoAcademicaEntity;
use App\Models\RecrutamentoFormacaoAcademicaModel;
use App\Models\RecrutamentoUsuarioModel;
use CodeIgniter\HTTP\ResponseInterface;

class FormacaoAcademica extends BaseController
{
    public static function index(int $idUsuario): array
    {
        $formacoesAcademicas = (new RecrutamentoFormacaoAcademicaModel)
            ->where('id_usuario', $idUsuario)
            ->orderBy('id_escolaridade', 'asc')
            ->orderBy('ano_conclusao', 'asc')
            ->findAll();
        $formacaoAcademicaEntity = new RecrutamentoFormacaoAcademicaEntity;
        $ensinoFundamental = $formacaoAcademicaEntity;
        $ensinoMedio = $graduacao = $posGraduacao = $mestrado = [];
        foreach ($formacoesAcademicas as $formacaoAcademica) {
            switch ($formacaoAcademica->id_escolaridade) {
                case 1:
                case 2:
                case 3:
                    $ensinoFundamental = $formacaoAcademica;
                    break;
                case 4:
                case 5:
                case 6:
                case 7:
                case 8:
                case 9:
                    $ensinoMedio[] = $formacaoAcademica;
                    break;
                case 10:
                case 11:
                case 12:
                    $graduacao[] = $formacaoAcademica;
                    break;
                case 13:
                case 14:
                case 15:
                    $posGraduacao[] = $formacaoAcademica;
                    break;
                case 16:
                case 17:
                case 18:
                    $mestrado[] = $formacaoAcademica;
                    break;
            }
        }
        return [
            'formacaoAcademicaPrimario' => $ensinoFundamental,
            'formacoesAcademicasEnsinoMedio' => array_pad($ensinoMedio, 3, $formacaoAcademicaEntity),
            'formacoesAcademicasGraduacao' => array_pad($graduacao, 6, $formacaoAcademicaEntity),
            'formacoesAcademicasPosGraduacao' => array_pad($posGraduacao, 3, $formacaoAcademicaEntity),
            'formacoesAcademicasMestrado' => array_pad($mestrado, 3, $formacaoAcademicaEntity),
        ];
    }

    public function save(int $idUsuario): ResponseInterface
    {
        $rows = $this->request->getPost();
        $escolaridade = $this->request->getPost('escolaridade');
        unset($rows['id_usuario'], $rows['escolaridade'], $rows['previous_url']);

        $arrId = array_filter($rows['id']);

        $db = db_connect();
        $db->transStart();

        $recrutamentoUsuarioModel = new RecrutamentoUsuarioModel;
        $db
            ->set('escolaridade', $escolaridade)
            ->where('id', $idUsuario)
            ->update('recrutamento_usuarios');

        if ($arrId) {
            $db
                ->where('id_usuario', $idUsuario)
                ->where_not_in('id', $arrId)
                ->delete('recrutamento_formacoes_academicas');
        }

        $arrData = [];
        foreach ($rows as $column => $values) {
            foreach ($values as $row => $value) {
                $arrData[$row][$column] = $value;
            }
        }

        $gruposEscolaridade = [
            0 => [0, 1, 2, 3],
            1 => ($arrData[1]['tipo'] ?? null) == 'T' ? [7, 8, 9] : [4, 5, 6],
            2 => ($arrData[2]['tipo'] ?? null) == 'T' ? [7, 8, 9] : [4, 5, 6],
            3 => ($arrData[3]['tipo'] ?? null) == 'T' ? [7, 8, 9] : [4, 5, 6],
            4 => [10, 11, 12],
            5 => [10, 11, 12],
            6 => [10, 11, 12],
            7 => [13, 14, 15],
            8 => [13, 14, 15],
            9 => [13, 14, 15],
            10 => [16, 17, 18],
            11 => [16, 17, 18],
            12 => [16, 17, 18],
        ];
        $niveisDeEscolaridade = [];
        foreach ($gruposEscolaridade as $k => $grupoEscolaridade) {
            if ($escolaridade < min($grupoEscolaridade)) {
                break;
            }
            $niveisDeEscolaridade[$k] = min($escolaridade, max($grupoEscolaridade));
        }

        $idFormacoesAcademicas = [0];
        foreach ($arrData as $k => $data) {
            if (strlen($data['instituicao']) == 0 or !array_key_exists($k, $niveisDeEscolaridade)) {
                continue;
            }

            $data['id_usuario'] = $idUsuario;
            $data['id_escolaridade'] = $niveisDeEscolaridade[$k];
            if (!(isset($data['curso']) and strlen($data['curso']) > 0)) {
                $data['curso'] = null;
            }
            if (!!empty($data['tipo'])) {
                $data['tipo'] = null;
            }
            if (strlen($data['ano_conclusao']) == 0) {
                $data['ano_conclusao'] = null;
            }
            if ($data['id']) {
                $db->update('recrutamento_formacoes_academicas', $data, ['id' => $data['id']]);
                $idFormacoesAcademicas[] = $data['id'];
            } else {
                $db->insert('recrutamento_formacoes_academicas', $data);
                $idFormacoesAcademicas[] = $db->insertId();
            }
        }

        $db
            ->where('id_usuario', $idUsuario)
            ->where_not_in('id', $idFormacoesAcademicas)
            ->delete('recrutamento_formacoes_academicas');

        $db->transComplete();

        if (!$db->transStatus()) {
            return $this->response->setStatusCode(422)->setJSON(['message' => 'Formação acadêmica salva com sucesso.']);
        }
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Formação acadêmica salva com sucesso.']);
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RecrutamentoFormacaoAcademicaModel, $id, 'Formação acadêmica excluída com sucesso.', 'Formação acadêmica não encontrada.');
    }
}