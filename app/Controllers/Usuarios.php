<?php

namespace App\Controllers;

use App\Cells\ActionCell;
use App\Entities\UsuarioEntity;
use App\Enums\UsuarioStatusEnum;
use App\Libraries\DataTables;
use App\Models\UsuarioModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Usuarios extends BaseController
{
    public function index(): string
    {
        return view('usuarios');
    }

    public function list(): ResponseInterface
    {
        $sql = (new UsuarioModel)
            ->builder()
            ->select('id, nome, email, tipo, status')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $status = UsuarioStatusEnum::labels();
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->nome,
                $row->email,
                $row->tipo,
                $status[$row->status],
                ActionCell::edit(
                    onclick: "editUsuario('" . url_to('usuarios.edit', $row->id) . "')",
                    title: 'Editar usuário'
                ) .
                ActionCell::delete(
                    onclick: "deleteUsuario('" . url_to('usuarios.delete', $row->id) . "', $row->id)",
                    title: 'Excluir usuário'
                ) .
                ActionCell::new(
                    onclick: "loginUsuario('" . url_to('usuarios.login', $row->id) . "', $row->id)",
                    title: 'Logar como usuário'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit($id): ResponseInterface
    {
        if ($data = (new UsuarioModel)->find($id)) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Usuário não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new UsuarioModel, new UsuarioEntity);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new UsuarioModel, $id, 'Usuário não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new UsuarioModel, $id);
    }

    public function login()
    {

    }
}
