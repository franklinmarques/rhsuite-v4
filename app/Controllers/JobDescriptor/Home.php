<?php

namespace App\Controllers\JobDescriptor;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Controllers\FiltersTrait;
use App\Enums\Usuario\StatusEnum;
use App\Enums\Usuario\TipoEnum;
use App\Libraries\DataTables;
use App\Models\EmpresaCargoModel;
use App\Models\EmpresaDepartamentoModel;
use App\Models\EmpresaFuncaoModel;
use App\Models\JobDescriptorModel;
use App\Models\UsuarioModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    use FiltersTrait;

    public function index(): string
    {
        return view('job_descriptor/home', ['totalFilters' => count($this->getQueryParams())]);
    }

    protected function getAllQueryBuilderData(): BaseBuilder
    {
        return db_connect()
            ->table('empresa_cargos a')
            ->select('a.nome AS cargo, b.nome AS funcao')
            ->select(["CONCAT(a.familia_cbo, '-', b.ocupacao_cbo) AS cbo"])
            ->select('c.id, , c.versao, c.data, a.id AS id_cargo, b.id AS id_funcao')
            ->join('empresa_funcoes b', 'b.id_cargo = a.id')
            ->join('job_descriptor c', 'c.id_cargo = a.id AND c.id_funcao = b.id', 'left')
            ->where('a.id_empresa', session('id_empresa'));
    }

    protected function setFilters($qb): array
    {
        parse_str($this->request->getPost('filtro'), $filtro);

        $cargos = db_connect()->newQuery()
            ->select('s.cargo')
            ->fromSubquery($qb, 's')
            ->groupBy('s.cargo')
            ->orderBy('s.cargo')
            ->get()
            ->getResultArray();
        $cargos = ['' => 'Todos'] + array_column($cargos, 'cargo', 'cargo');

        $funcoes = db_connect()->newQuery()
            ->select('s.funcao')
            ->fromSubquery($qb, 's')
            ->where('s.cargo', $filtro['cargo'] ?? null)
            ->groupBy('s.funcao')
            ->orderBy('s.funcao')
            ->get()
            ->getResultArray();
        $funcoes = ['' => 'Todas'] + array_column($funcoes, 'funcao', 'funcao');

        $versoes = db_connect()->newQuery()
            ->select('s.versao')
            ->fromSubquery($qb, 's')
            ->where('s.cargo', $filtro['cargo'] ?? null)
            ->where('s.funcao', $filtro['funcao'] ?? null)
            ->groupBy('s.versao')
            ->orderBy('s.versao')
            ->get()
            ->getResultArray();
        $versoes = ['' => 'Todas'] + array_column($versoes, 'versao', 'versao');

        return [
            'cargo' => form_dropdown('', $cargos, $filtro['cargo'] ?? ''),
            'funcao' => form_dropdown('', $funcoes, $filtro['funcao'] ?? ''),
            'versao' => form_dropdown('', $versoes, $filtro['versao'] ?? ''),
        ];
    }

    public function list(): ResponseInterface
    {
        parse_str($this->request->getPost('filtro'), $filtro);
        $qb = $this->getAllQueryBuilderData();
        $multiselect = $this->setFilters($qb);
        $sql = $qb
            ->when($filtro['cargo'] ?? null, static function ($qb, $cargo) {
                $qb->where('a.nome', $cargo);
            })
            ->when($filtro['funcao'] ?? null, static function ($qb, $funcao) {
                $qb->where('b.nome', $funcao);
            })
            ->when($filtro['versao'] ?? null, static function ($qb, $versao) {
                $qb->where('c.versao', $versao);
            })
            ->orderBy('a.nome', 'asc')
            ->orderBy('b.nome', 'asc')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->cargo,
                $row->funcao,
                $row->cbo,
                ButtonCell::new(
                    onclick: "addVersao('" . url_to('job_descriptor.new', $row->id_funcao) . "')",
                    title: 'Adicionar versão de cargo/função',
                    text: 'Versão'
                ),
                $row->versao,
                ButtonCell::edit(
                    onclick: "editVersao('" . url_to('job_descriptor.edit', $row->id ?? 0) . "')",
                    title: 'Editar versão de cargo/função',
                    disabled: !$row->id
                ) .
                ButtonCell::delete(
                    onclick: "deleteVersao('" . url_to('job_descriptor.delete', $row->id ?? 0) . "', '$row->cargo')",
                    title: 'Excluir versão de cargo/função',
                    disabled: !$row->id
                ) .
                ButtonCell::call(
                    onclick: "editRespondentes('" . url_to('job_descriptor.edit_respondentes', $row->id ?? 0) . "')",
                    title: 'Gerenciar respondentes',
                    text: 'Respondentes',
                    disabled: !$row->id
                ) .
                ButtonCell::goTo(
                    href: url_to('job_descriptor.relatorio', $row->id ?? 0),
                    title: 'Visualizar relatório',
                    text: 'Relatório',
                    disabled: !$row->id
                ),
            ];
        }
        $output->data = $data;
        $output->multiselect = $multiselect;
        return $this->response->setJSON($output);
    }

    public function new(int $idFuncao): ResponseInterface
    {
        if (!$idCargo = (new EmpresaFuncaoModel)->find($idFuncao)?->id_cargo) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Cargo/função não encontrados.']);
        }
        $cargos = (new EmpresaCargoModel)
            ->where('id_empresa', session('id_empresa'))
            ->orderBy('nome')
            ->asArray()
            ->findAll();
        $cargos = ['' => 'Todos'] + array_column($cargos, 'nome', 'id');
        $funcoes = (new EmpresaFuncaoModel)
            ->where('id_cargo', $idCargo)
            ->orderBy('nome')
            ->asArray()
            ->findAll();
        $funcoes = ['' => 'Todas'] + array_column($funcoes, 'nome', 'id');
        $versoes = (new JobDescriptorModel)
            ->where('id_empresa', session('id_empresa'))
            ->where('id_cargo', $idCargo)
            ->where('id_funcao', $idFuncao)
            ->orderBy('versao')
            ->asArray()
            ->findAll();
        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');
        $data = [
            'cargos' => form_dropdown('', $cargos, $idCargo),
            'funcoes' => form_dropdown('', $funcoes, $idFuncao),
            'versoes' => form_dropdown('', $versoes, ''),
        ];
        return $this->response->setJSON($data);
    }

    public function edit(int $id)
    {
        if (!$data = (new JobDescriptorModel)->find($id)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Registro não encontrado.']);
        }
        return $this->response->setJSON($data);
    }

    public function create()
    {

    }

    public function update(int $id)
    {

    }

    public function delete(int $id)
    {

    }

    public function editRespondentes(int $id)
    {
        if (!$jobDescriptor = (new JobDescriptorModel)->find($id)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Descritor não encontrado.']);
        }
        $respondentes = array_column($jobDescriptor->respondentes, 'id_usuario');
        $departamentos = (new EmpresaDepartamentoModel)
            ->where('id_empresa', session('id_empresa'))
            ->orderBy('nome')
            ->asArray()
            ->findAll();
        $departamentos = ['' => 'Todos'] + array_column($departamentos, 'nome', 'id');
        $usuarios = (new UsuarioModel)
            ->where('id_empresa', session('id_empresa'))
            ->where('tipo', TipoEnum::FUNCIONARIO->value)
            ->where('status', StatusEnum::ATIVO->value)
            ->orderBy('nome')
            ->asArray()
            ->findAll();
        $usuarios = array_column($usuarios, 'nome', 'id');
        return $this->response->setJSON([
            'id_descritor' => $jobDescriptor->id,
            'departamentos' => form_dropdown('', $departamentos),
            'respondentes' => form_multiselect('', $usuarios, $respondentes),
        ]);
    }

    public function saveRespondentes(int $id)
    {

    }
}
