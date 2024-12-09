<?php

namespace App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RecrutamentoDocumentacaoEntity;
use App\Libraries\DataTables;
use App\Models\RecrutamentoDocumentacaoModel;
use CodeIgniter\HTTP\ResponseInterface;

class Documentos extends BaseController
{
    public function listDocumentos(int $idCandidato): ResponseInterface
    {
        $sql = db_connect()
            ->table('recrutamento_documentacoes')
            ->select('tipo, arquivo, id')
            ->where('id_usuario', $idCandidato)
            ->getCompiledSelect();
        $output = (new DataTables(['search' => ['nome', 'arquivo']]))->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->tipo,
                $row->arquivo,
                ActionCell::edit(
                    onclick: "editDocumento('" . url_to('banco_de_candidatos.edit_documento', $row->id) . "')",
                    title: 'Editar documento'
                ) .
                ActionCell::edit(
                    onclick: "visualizarDocumento('" . url_to('banco_de_candidatos.show_documento', $row->id) . "')",
                    title: 'Visualizar documento',
                    text: 'Visualizar'
                ) .
                ActionCell::delete(
                    onclick: "deleteDocumento('" . url_to('banco_de_candidatos.delete_documento', $row->id) . "', '$row->arquivo')",
                    title: 'Excluir documento'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function editDocumento(int $id): ResponseInterface
    {
        if (!$data = (new RecrutamentoDocumentacaoModel)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON('Documento não encontrado.');
        }
        return $this->response->setJSON($data);
    }

    public function showDocumento(int $id): ResponseInterface
    {
        if (!$data = (new RecrutamentoDocumentacaoModel)->find($id)) {
            return $this->response->setStatusCode(404)->setJSON('Documento não encontrado.');
        }
        return $this->response->setJSON($data);
    }

    public function addDocumento(int $idCandidato): ResponseInterface
    {
        $documentacao = new RecrutamentoDocumentacaoEntity;
        $documentacao->id_usuario = $idCandidato;
        return $this->baseCreate(new RecrutamentoDocumentacaoModel, $documentacao, 'Documento criado com sucesso!');
    }

    public function updateDocumento(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RecrutamentoDocumentacaoModel, $id, 'Documento atualizado com sucesso!', 'Documento não encontrado.');
    }

    public function deleteDocumento(int $id): ResponseInterface
    {
        return $this->baseDelete(new RecrutamentoDocumentacaoModel, $id, 'Documento excluído com sucesso!', 'Documento não encontrado.');
    }
}