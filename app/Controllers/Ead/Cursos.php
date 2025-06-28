<?php

namespace App\Controllers\Ead;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\EadCursoEntity;
use App\Enums\EadCurso\PublicoEnum;
use App\Libraries\DataTables;
use App\Models\EadCursoModel;
use CodeIgniter\HTTP\ResponseInterface;

class Cursos extends BaseController
{
    public function index(): string
    {
        return view('ead/cursos');
    }

    public function list(): ResponseInterface
    {
        if (!empty($post['publico']) and $this->session->userdata('tipo') == 'administrador') {
            $sql .= " AND a.publico = '{$post['publico']}'";
        }
        if (!empty($post['tipo']) and $this->session->userdata('tipo') == 'empresa') {
            switch ($post['tipo']) {
                case '1':
                    $sql .= " AND a.id_empresa = {$this->session->userdata('id')}";
                    break;
                case '2':
                    $sql .= " AND a.id_empresa != {$this->session->userdata('id')} AND b.tipo = 'Administrador' AND a.publico = 1";
                    break;
                case '3':
                    $sql .= " AND NOT (a.id_empresa = {$this->session->userdata('id')} OR b.tipo = 'Administrador' AND a.publico = 1) AND d.id IS NOT NULL";
                    break;
                case '4':
                    $sql .= " AND NOT (a.id_empresa = {$this->session->userdata('id')} OR b.tipo = 'Administrador' AND a.publico = 1) AND d.id IS NULL";
            }
        }
        if ($post['categoria']) {
            $sql .= " AND a.categoria = '{$post['categoria']}'";
        }
        if ($post['area_conhecimento']) {
            $sql .= " AND a.area_conhecimento = '{$post['area_conhecimento']}'";
        }

        $idEmpresa = $this->request->getGet('');
        $id = session('id');
        $sql = db_connect()
            ->table('ead_cursos a')
            ->select('id')
            ->select(PublicoEnum::dbCase('publico'))
            ->select('id AS tipo', false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('ead_cursos_paginas c', 'c.id_curso = a.id', 'left')
            ->join('ead_usuarios d', "d.id_curso = a.id AND d.id_usuario = '$id'", 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->when($idEmpresa, static function ($qb, $idEmpresa) {
                $qb->where('a.publico', $idEmpresa);
            })
            ->when($idEmpresa, static function ($qb, $idEmpresa) {
                $qb->where('a.publico', $idEmpresa);
            })
            ->when($idEmpresa, static function ($qb, $idEmpresa) {
                $qb->where('a.publico', $idEmpresa);
            })
            ->groupBy('a.id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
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

    public function edit($id): ResponseInterface
    {
        return $this->baseEdit(new EadCursoModel, $id, 'Treinamento não encontrado.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new EadCursoModel, new EadCursoEntity, 'Treinamento criado com sucesso!');
    }

    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new EadCursoModel, $id, 'Treinamento atualizado com sucesso!', 'Treinamento não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new EadCursoModel, $id, 'Treinamento excluído com sucesso!');
    }
}