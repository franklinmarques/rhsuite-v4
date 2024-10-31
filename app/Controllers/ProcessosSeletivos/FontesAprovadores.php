<?php

namespace App\Controllers\ProcessosSeletivos;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RequisicaoDePessoalAprovadorEntity;
use App\Entities\RequisicaoDePessoalFonteEntity;
use App\Libraries\DataTables;
use App\Models\RequisicaoDePessoalAprovadorModel;
use App\Models\RequisicaoDePessoalFonteModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class FontesAprovadores extends BaseController
{
    public function index(): string
    {
        return view('processos_seletivos/fontes_aprovadores');
    }

    public function listFontes(): ResponseInterface
    {
        $sql = db_connect()
            ->table('requisicoes_pessoal_fontes')
            ->select('nome, id')
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                ActionCell::edit(
                    onclick: "editFonte('" . url_to('processos_seletivos.fontes_aprovadores.edit_fonte', $row->id) . "')",
                    title: 'Editar fonte'
                ) .
                ActionCell::delete(
                    onclick: "deleteFonte('" . url_to('processos_seletivos.fontes_aprovadores.delete_fonte', $row->id) . "', '$row->nome')",
                    title: 'Excluir fonte'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function listAprovadores(): ResponseInterface
    {
        $sql = db_connect()
            ->table('requisicoes_pessoal_aprovadores AS a')
            ->select('b.nome, a.id_usuario')
            ->join('usuarios AS b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                ActionCell::delete(
                    onclick: "deleteAprovador('" . url_to('processos_seletivos.fontes_aprovadores.delete_aprovador', $row->id_usuario) . "', '$row->nome')",
                    title: 'Excluir aprovador(a)'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    /**
     * @throws ReflectionException
     */
    public function createFonte(): ResponseInterface
    {
        return $this->baseCreate(new RequisicaoDePessoalFonteModel, new RequisicaoDePessoalFonteEntity, 'Fonte criada com sucesso!');
    }

    public function editFonte(int $id): ResponseInterface
    {
        return $this->baseEdit(new RequisicaoDePessoalFonteModel, $id, 'Fonte não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function updateFonte(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalFonteModel, $id, 'Fonte atualizada com sucesso!', 'Fonte não encontrada.');
    }

    public function deleteFonte(int $id): ResponseInterface
    {
        return $this->baseDelete(new RequisicaoDePessoalFonteModel, $id, 'Fonte excluída com sucesso!');
    }

    public function newAprovador(): ResponseInterface
    {
        $cargos = db_connect()
            ->table('usuarios a')
            ->select('DISTINCT(a.cargo) AS cargo', false)
            ->join('requisicoes_pessoal_aprovadores b', 'b.id_usuario = a.id', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('CHAR_LENGTH(a.cargo) >', 0)
            ->where('b.id_usuario')
            ->orderBy('a.cargo', 'asc')
            ->get()
            ->getResult();
        $options['cargo'] = ['' => 'Todos'] + array_column($cargos, 'cargo', 'cargo');
        $data['cargo'] = form_dropdown('cargo', $options['cargo'], '');
        return $this->response->setJSON($data);
    }

    public function searchAprovadores(): ResponseInterface
    {
        $idUsuario = $this->request->getPost('id_usuario');
        $qb = db_connect()
            ->table('usuarios a')
            ->select('a.id, a.nome')
            ->join('requisicoes_pessoal_aprovadores b', 'b.id_usuario = a.id', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->where('a.tipo', 'funcionario')
            ->where('b.id_usuario');
        if ($cargo = $this->request->getPost('cargo')) {
            $qb->where('a.cargo', $cargo);
        }
        $usuarios = $qb
            ->orderBy('a.nome', 'asc')
            ->get()
            ->getResult();
        $options['id_usuario'] = ['' => 'selecione...'] + array_column($usuarios, 'nome', 'id');
        $data['id_usuario'] = form_dropdown('id_usuario', $options['id_usuario'], $idUsuario);
        return $this->response->setJSON($data);
    }

    /**
     * @throws ReflectionException
     */
    public function createAprovador(): ResponseInterface
    {
        return $this->baseCreate(new RequisicaoDePessoalAprovadorModel, new RequisicaoDePessoalAprovadorEntity, 'Aprovador(a) criado(a) com sucesso!');
    }

    public function deleteAprovador(int $id): ResponseInterface
    {
        return $this->baseDelete(new RequisicaoDePessoalAprovadorModel, $id, 'Aprovador(a) excluído(a) com sucesso!');
    }
}