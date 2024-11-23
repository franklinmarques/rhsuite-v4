<?php

namespace App\Controllers\JobDescriptor;

use App\Controllers\BaseController;
use App\Libraries\DataTables;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('job_descriptor');
    }

    public function list(): ResponseInterface
    {
        parse_str($this->request->getPost('busca'), $busca);
        $sql = db_connect()
            ->table('empresa_cargos a')
            ->select('a.nome AS cargo, b.nome AS funcao')
            ->select(["CONCAT(a.familia_cbo, '-', b.ocupacao_cbo) AS cbo"])
            ->select('c.id, , c.versao, c.data, a.id AS id_cargo, b.id AS id_funcao')
            ->join('empresa_funcoes b', 'b.id_cargo = a.id')
            ->join('job_descriptor c', 'c.id_cargo = a.id AND c.id_funcao = b.id', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->when($busca['cargo'] ?? null, static function ($qb, $cargo) {
                $qb->where('a.nome', $cargo);
            })
            ->when($busca['funcao'] ?? null, static function ($qb, $funcao) {
                $qb->where('b.nome', $funcao);
            })
            ->when($busca['versao'] ?? null, static function ($qb, $versao) {
                $qb->where('c.id', $versao);
            })
            ->orderBy('a.nome', 'asc')
            ->orderBy('b.nome', 'asc')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            if ($row->id) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editVersao(\'' . $row->id . '\')" title="Editar versão de cargo/função"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteVersao(\'' . $row->id . '\')" title="Excluir versão de cargo/função"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-info" onclick="editRespondentes(\'' . $row->id . '\')" title="Respondentes">Respondentes</button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('job_descriptor/relatorio/' . $row->id) . '" title="Visualizar"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info disabled" title="Editar versão de cargo/função"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger disabled" title="Excluir versão de cargo/função"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-info disabled" title="Respondentes">Respondentes</button>
                          <button class="btn btn-sm btn-primary disabled" title="Visualizar"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</button>';
            }
            $data[] = [
                $row->cargo,
                $row->funcao,
                $row->cbo,
                '<button class="btn btn-sm btn-info" onclick="addVersao(\'' . $row->id_cargo . '\', \'' . $row->id_funcao . '\')" title="Adicionar versão de cargo/função"><i class="glyphicon glyphicon-plus"></i> Versão</button>',
                $row->versao,
                $acoes,
//                ActionCell::edit(
//                    onclick: "editCargo('" . url_to('cargos_funcoes.edit_cargo', $row->id) . "')",
//                    title: 'Editar cargo'
//                ) .
//                ActionCell::delete(
//                    onclick: "deleteCargo('" . url_to('cargos_funcoes.delete_cargo', $row->id) . "', '$row->cargo')",
//                    title: 'Excluir cargo'
//                ) .
//                ActionCell::new(
//                    onclick: "addFuncao('" . url_to('cargos_funcoes.new_funcao', $row->id) . "')",
//                    title: 'Criar função',
//                    text: 'Função'
//                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function create()
    {

    }

    public function edit(int $id)
    {

    }

    public function update(int $id)
    {

    }

    public function delete(int $id)
    {

    }
}
