<?php

namespace App\Controllers;

use App\Cells\ActionCell;
use App\Entities\DocumentoTipoEntity;
use App\Enums\DocumentoTipoCategoriaEnum;
use App\Libraries\DataTables;
use App\Models\DocumentoTipoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class DocumentosTipos extends BaseController
{
    public function index(): string
    {
        return view('documento_tipos', ['categorias' => DocumentoTipoCategoriaEnum::labels()]);
    }

    public function list(): ResponseInterface
    {
        $sql = (new DocumentoTipoModel)
            ->builder()
            ->select('id, categoria, descricao')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $categorias = DocumentoTipoCategoriaEnum::labels();
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $categorias[$row->categoria] ?? null,
                $row->descricao,
                ActionCell::edit(
                    onclick: "editDocumentoTipo('" . url_to('documento_tipos.edit', $row->id) . "')",
                    title: 'Editar tipo de documento'
                ) .
                ActionCell::delete(
                    onclick: "deleteDocumentoTipo('" . url_to('documento_tipos.delete', $row->id) . "', $row->id)",
                    title: 'Excluir tipo de documento'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit($id): ResponseInterface
    {
        return $this->baseEdit(new DocumentoTipoModel, $id, 'Tipo de documento não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new DocumentoTipoModel, new DocumentoTipoEntity, 'Tipo de documento criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new DocumentoTipoModel, $id, 'Tipo de documento atualizado com sucesso!', 'Tipo de documento não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new DocumentoTipoModel, $id, 'Tipo de documento excluído com sucesso!');
    }
}
