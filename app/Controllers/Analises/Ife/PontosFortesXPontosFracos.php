<?php

namespace App\Controllers\Analises\Ife;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseIfeAmbienteEntity;
use App\Enums\AnaliseIfeAmbiente\StatusEnum;
use App\Libraries\DataTables;
use App\Models\AnaliseIfeAmbienteModel;
use CodeIgniter\HTTP\ResponseInterface;

class PontosFortesXPontosFracos extends BaseController
{
    public function index(int $idAnalise): string
    {
        if (!$data = (new AnaliseIfeAmbienteModel)->find($idAnalise)) {
            $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
            return view('errors/html/error_400', ['message' => 'Análise IFE de origem não encontrada.']);
        }
        return view('analises/ife/pontos_fortes_x_pontos_fracos', [
            'idAnalise' => $idAnalise,
            'nomeAnalise' => $data->analise_ife->nome,
        ]);
    }

    public function list(int $idAnalise): ResponseInterface
    {
        $sql = db_connect()
            ->table('analise_ife_ambientes AS a')
            ->select('b.nome, b.data')
            ->select(StatusEnum::dbCase('a.status'))
            ->select('a.ponto_fraco_forte, a.id')
            ->select(["DATE_FORMAT(b.data, '%d/%m/%Y') AS data_de"], false)
            ->join('analise_ife b', 'b.id = a.id_analise')
            ->where('b.id_empresa', session('id_empresa'))
            ->where('a.id_analise', $idAnalise)
            ->getCompiledSelect();
        $output = (new DataTables(['search' => ['nome', 'descricao']]))->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_de,
                $row->status,
                $row->ponto_fraco_forte,
                ActionCell::edit(
                    onclick: "editAmbienteInterno('" . url_to('analises_ife.ambientes.edit', $row->id ?? 0) . "')",
                    title: 'Editar tipo de ponto'
                ) .
                ActionCell::delete(
                    onclick: "deleteAmbienteInterno('" . url_to('analises_ife.ambientes.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir tipo de ponto'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseIfeAmbienteModel, $id, 'Análise IFE não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseIfeAmbienteModel, new AnaliseIfeAmbienteEntity, 'Análise IFE criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseIfeAmbienteModel, $id, 'Análise IFE atualizada com sucesso.', 'Análise IFE não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseIfeAmbienteModel, $id, 'Análise IFE excluída com sucesso.');
    }
}