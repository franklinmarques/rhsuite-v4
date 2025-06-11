<?php

namespace App\Controllers\Plataforma;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\DocumentoTermoEntity;
use App\Enums\DocumentoTermo\TipoEnum;
use App\Libraries\DataTables;
use App\Models\DocumentoTermoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class DocumentosTermos extends BaseController
{
    public function index(): string
    {
        return view('plataforma/documentos_termos');
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('documentos_termos')
            ->select('nome')
            ->select(TipoEnum::dbCase('tipo'))
            ->select('id')
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->tipo,
                ButtonCell::edit(
                    onclick: "editTermo('" . url_to('documentos_termos.edit', $row->id) . "')",
                    title: 'Editar termo'
                ) .
                ButtonCell::delete(
                    onclick: "deleteTermo('" . url_to('documentos_termos.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir termo'
                ) .
                ButtonCell::print(
                    href: url_to('documentos_termos.show', $row->id),
                    title: 'Visualizar documento',
                    text: 'Documento'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function create(): ResponseInterface
    {
        $entity = new DocumentoTermoEntity($this->request->getPost());
        $entity->id_empresa = session('id_empresa');
        return $this->baseCreate(new DocumentoTermoModel, $entity, 'Termo criado com sucesso!');
    }

    public function edit(int $id): ResponseInterface
    {
        if ($data = (new DocumentoTermoModel)->find($id)) {
//        $data->arquivo = null;
            return $this->response->setJSON($data->toArray(), 'json-unencoded');
        }
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Termo não encontrado.']);
        }
        throw new PageNotFoundException('Termo não encontrado.');
//        return $this->baseEdit(new DocumentoTermoModel, $id, 'Termo não encontrado.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new DocumentoTermoModel, $id, 'Termo atualizado com sucesso!', 'Termo não encontrado.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new DocumentoTermoModel, $id, 'Termo excluído com sucesso!');
    }

    public function show(int $id): ResponseInterface
    {
        $documento = (new DocumentoTermoModel)->find($id);
        return $this->response->download($documento->arquivo->getRealPath(), null);
    }
}