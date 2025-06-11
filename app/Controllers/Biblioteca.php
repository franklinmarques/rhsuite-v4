<?php

namespace App\Controllers;

use App\Cells\ButtonCell;
use App\Entities\BibliotecaEntity;
use App\Enums\Biblioteca\TipoEnum;
use App\Libraries\DataTables;
use App\Models\BibliotecaModel;
use App\Models\CategoriaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Biblioteca extends BaseController
{
    public function index(): string
    {
        return view('biblioteca');
    }

    public function list(): ResponseInterface
    {
        $sql = (new BibliotecaModel)
            ->builder()
            ->select('id, titulo, disciplina')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->titulo,
                $row->disciplina,
                ButtonCell::edit(
                    onclick: "editBiblioteca('" . url_to('biblioteca.edit', $row->id) . "')",
                    title: 'Editar biblioteca'
                ) .
                ButtonCell::delete(
                    onclick: "deleteBiblioteca('" . url_to('biblioteca.delete', $row->id) . "', $row->id)",
                    title: 'Excluir biblioteca'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    private function getCategorias(): array
    {
        $categorias = (new CategoriaModel)->select('id, curso')->orderBy('curso')->findAll();
        return array_column($categorias, 'curso', 'id');
    }

    public function new(): ResponseInterface
    {
        $data = [
            'tipos' => form_dropdown('', TipoEnum::dropdown()),
            'categorias' => form_dropdown('', $this->getCategorias()),
        ];
        return $this->response->setJSON($data);
    }

    public function edit($id): ResponseInterface
    {
        if ($data = (new BibliotecaModel)->find($id)) {
            $data->tipos = form_dropdown('', TipoEnum::dropdown(), $data->tipo);
            $data->categorias = form_dropdown('', $this->getCategorias(), $data->id_categoria);
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Biblioteca não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new BibliotecaModel, new BibliotecaEntity, 'Biblioteca criada com sucesso!');
    }

    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new BibliotecaModel, $id, 'Biblioteca atualizada com sucesso!', 'Biblioteca não encontrada.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new BibliotecaModel, $id, 'Biblioteca excluída com sucesso!');
    }
}
