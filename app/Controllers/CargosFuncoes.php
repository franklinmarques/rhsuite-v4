<?php

namespace App\Controllers;

use App\Cells\ActionCell;
use App\Entities\EmpresaCargoEntity;
use App\Entities\EmpresaFuncaoEntity;
use App\Libraries\DataTables;
use App\Models\EmpresaCargoModel;
use App\Models\EmpresaFuncaoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class CargosFuncoes extends BaseController
{
    public function index(): string
    {
        return view('cargos_funcoes');
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('empresa_cargos a')
            ->select('a.nome AS cargo, a.familia_cbo, a.id', false)
            ->select('b.nome AS funcao, b.ocupacao_cbo, b.id AS id_funcao', false)
            ->join('empresa_funcoes b', 'b.id_cargo = a.id', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->groupBy('a.id, b.id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->cargo,
                $row->familia_cbo,
                ActionCell::edit(
                    onclick: "editCargo('" . url_to('cargos_funcoes.edit_cargo', $row->id) . "')",
                    title: 'Editar cargo'
                ) .
                ActionCell::delete(
                    onclick: "deleteCargo('" . url_to('cargos_funcoes.delete_cargo', $row->id) . "', '$row->cargo')",
                    title: 'Excluir cargo'
                ) .
                ActionCell::new(
                    onclick: "addFuncao('" . url_to('cargos_funcoes.new_funcao', $row->id) . "')",
                    title: 'Criar função',
                    text: 'Função',
                ),
                $row->funcao,
                $row->ocupacao_cbo,
                ActionCell::edit(
                    onclick: "editFuncao('" . url_to('cargos_funcoes.edit_funcao', $row->id_funcao ?? 0) . "')",
                    title: 'Editar função',
                    disabled: is_null($row->id_funcao)
                ) .
                ActionCell::delete(
                    onclick: "deleteFuncao('" . url_to('cargos_funcoes.delete_funcao', $row->id_funcao ?? 0) . "', '$row->funcao')",
                    title: 'Excluir função',
                    disabled: is_null($row->id_funcao)
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function editCargo(int $id): ResponseInterface
    {
        return $this->baseEdit(new EmpresaCargoModel, $id, 'Cargo não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function createCargo(): ResponseInterface
    {
        return $this->baseCreate(new EmpresaCargoModel, new EmpresaCargoEntity, 'Cargo criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function updateCargo(int $id): ResponseInterface
    {
        return $this->baseUpdate(new EmpresaCargoModel, $id, 'Cargo atualizado com sucesso!', 'Cargo não encontrado.');
    }

    public function deleteCargo(int $id): ResponseInterface
    {
        return $this->baseDelete(new EmpresaCargoModel, $id, 'Cargo excluído com sucesso!');
    }

    public function newFuncao(int $idCargo): ResponseInterface
    {
        if ($data = (new EmpresaCargoModel)->select('id as id_cargo, nome AS nome_cargo')->find($idCargo)) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Cargo não encontrado.');
    }

    public function editFuncao(int $id): ResponseInterface
    {
        $data = db_connect()
            ->table('empresa_funcoes a')
            ->select('a.*, b.nome AS nome_cargo', false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('a.id', $id)
            ->get()
            ->getRow();
        if ($data) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Função não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function createFuncao(): ResponseInterface
    {
        return $this->baseCreate(new EmpresaFuncaoModel, new EmpresaFuncaoEntity, 'Função criada com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function updateFuncao(int $id): ResponseInterface
    {
        return $this->baseUpdate(new EmpresaFuncaoModel, $id, 'Função atualizada com sucesso!', 'Função não encontrada.');
    }

    public function deleteFuncao(int $id): ResponseInterface
    {
        return $this->baseDelete(new EmpresaFuncaoModel, $id, 'Função excluída com sucesso!');
    }
}
