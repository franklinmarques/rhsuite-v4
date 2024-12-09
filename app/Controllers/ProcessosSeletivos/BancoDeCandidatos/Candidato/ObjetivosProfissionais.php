<?php

namespace App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato;

use App\Controllers\BaseController;
use App\Entities\RecrutamentoObjetivoProfissionalEntity;
use App\Models\RecrutamentoObjetivoProfissionalModel;

class ObjetivosProfissionais extends BaseController
{
    public static function index(int $idUsuario): RecrutamentoObjetivoProfissionalEntity
    {
        $objetivosProfissionais = (new RecrutamentoObjetivoProfissionalModel)
            ->where('id_usuario', $idUsuario)->first();
        if (empty($objetivosProfissionais)) {
            $objetivosProfissionais = new RecrutamentoObjetivoProfissionalEntity;
            $objetivosProfissionais->id_usuario = $idUsuario;
        }
        return $objetivosProfissionais;
    }

    public function save(int $idUsuario)
    {
        $data = $this->request->getPost();

        if (strlen($data['objetivos']) == 0) {
            exit(json_encode(['aviso' => 'O campo Objetivos é obrigatório', 'redireciona' => 0, 'pagina' => '']));
        } elseif (strlen($data['objetivos']) > 65535) {
            exit(json_encode(['aviso' => 'O campo Objetivos não pode ultrapassar 65535 caracteres', 'redireciona' => 0, 'pagina' => '']));
        }

        if (strlen($data['areas_interesse']) == 0) {
            exit(json_encode(['aviso' => 'O campo Áreas de Interesse é obrigatório', 'redireciona' => 0, 'pagina' => '']));
        } elseif (strlen($data['areas_interesse']) > 65535) {
            exit(json_encode(['aviso' => 'O campo Áreas de Interesse não pode ultrapassar 65535 caracteres', 'redireciona' => 0, 'pagina' => '']));
        }

        if (strlen($data['pretensao_salarial']) > 0) {
            $data['pretensao_salarial'] = str_replace(['.', ','], ['', '.'], $data['pretensao_salarial']);
        } else {
            $data['pretensao_salarial'] = null;
        }

        $objetivosExistente = $this->db
            ->where('id', $data['id'])
            ->get('recrutamento_objetivos_profissionais')
            ->row_array();

        if (!empty($objetivosExistente)) {
            $this->db->update('recrutamento_objetivos_profissionais', $data, ['id' => $objetivosExistente['id']]);
        } else {
            $data['id_usuario'] = $idUsuario;
            $this->db->insert('recrutamento_objetivos_profissionais', $data);
        }
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Senha atualizada com sucesso!']);
    }
}