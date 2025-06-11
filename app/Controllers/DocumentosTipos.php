<?php

namespace App\Controllers;

use App\Cells\ButtonCell;
use App\Entities\DocumentoTipoEntity;
use App\Enums\DocumentoTipo\CategoriaEnum;
use App\Libraries\DataTables;
use App\Models\DocumentoTipoModel;
use CodeIgniter\HTTP\ResponseInterface;

class DocumentosTipos extends BaseController
{
    public function index(): string
    {
        return view('documento_tipos', [
            'totalFilters' => count($this->getQueryParams()),
            'categorias' => CategoriaEnum::labels(),
        ]);
    }

    public function list(): ResponseInterface
    {
        parse_str($this->request->getPost('filtro'), $filtro);
        $sql = (new DocumentoTipoModel)
            ->builder()
            ->select('id')
            ->select(CategoriaEnum::dbCase('categoria'))
            ->select('descricao')
            ->when($filtro['categoria'] ?? null, static function ($qb, $categoria) {
                $qb->where('categoria', CategoriaEnum::tryLabel($categoria)?->value);
            })->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->categoria,
                $row->descricao,
                ButtonCell::edit(
                    onclick: "editDocumentoTipo('" . url_to('tipos_de_documentos.edit', $row->id) . "')",
                    title: 'Editar tipo de documento'
                ) .
                ButtonCell::delete(
                    onclick: "deleteDocumentoTipo('" . url_to('tipos_de_documentos.delete', $row->id) . "', $row->id)",
                    title: 'Excluir tipo de documento'
                ),
            ];
        }
        $output->data = $data;
        $output->filtroCategoria = ['categoria' => $filtro['categoria'] ?? ''];
        return $this->response->setJSON($output);
    }

    public function edit($id): ResponseInterface
    {
        return $this->baseEdit(new DocumentoTipoModel, $id, 'Tipo de documento não encontrado.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new DocumentoTipoModel, new DocumentoTipoEntity, 'Tipo de documento criado com sucesso!');
    }

    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new DocumentoTipoModel, $id, 'Tipo de documento atualizado com sucesso!', 'Tipo de documento não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new DocumentoTipoModel, $id, 'Tipo de documento excluído com sucesso!');
    }
}
