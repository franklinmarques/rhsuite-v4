<?php

namespace App\Controllers;

use App\Cells\ActionCell;
use App\Entities\EmpresaAreaEntity;
use App\Entities\EmpresaDepartamentoEntity;
use App\Entities\EmpresaSetorEntity;
use App\Libraries\DataTables;
use App\Models\EmpresaAreaModel;
use App\Models\EmpresaDepartamentoModel;
use App\Models\EmpresaSetorModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class DepartamentosAreasSetores extends BaseController
{
    public function index(): string
    {
        return view('departamentos_areas_setores');
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('empresa_departamentos a')
            ->select('a.nome AS departamento, a.id', false)
            ->select('b.nome AS area, b.id AS id_area', false)
            ->select('c.nome AS setor, c.id AS id_setor', false)
            ->join('empresa_areas b', 'b.id_departamento = a.id', 'left')
            ->join('empresa_setores c', 'c.id_area = b.id', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->groupBy('a.id, b.id, c.id')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->departamento,
                ActionCell::edit(
                    onclick: "editDepartamento('" . url_to('departamentos_areas_setores.edit_departamento', $row->id) . "')",
                    title: 'Editar departamento'
                ) .
                ActionCell::delete(
                    onclick: "deleteDepartamento('" . url_to('departamentos_areas_setores.delete_departamento', $row->id) . "', '$row->departamento')",
                    title: 'Excluir departamento'
                ) .
                ActionCell::new(
                    onclick: "addArea('" . url_to('departamentos_areas_setores.new_area', $row->id) . "')",
                    title: 'Criar área',
                    text: 'Área'
                ),
                $row->area,
                ActionCell::edit(
                    onclick: "editArea('" . url_to('departamentos_areas_setores.edit_area', $row->id_area ?? 0) . "')",
                    title: 'Editar área',
                    disabled: is_null($row->id_area)
                ) .
                ActionCell::delete(
                    onclick: "deleteArea('" . url_to('departamentos_areas_setores.delete_area', $row->id_area ?? 0) . "', '$row->area')",
                    title: 'Excluir área',
                    disabled: is_null($row->id_area)
                ) .
                ActionCell::new(
                    onclick: "addSetor('" . url_to('departamentos_areas_setores.new_setor', $row->id_area ?? 0) . "')",
                    title: 'Criar setor',
                    text: 'Setor',
                    disabled: is_null($row->id_area)

                ),
                $row->setor,
                ActionCell::edit(
                    onclick: "editSetor('" . url_to('departamentos_areas_setores.edit_setor', $row->id_setor ?? 0) . "')",
                    title: 'Editar setor',
                    disabled: is_null($row->id_setor)
                ) .
                ActionCell::delete(
                    onclick: "deleteSetor('" . url_to('departamentos_areas_setores.delete_setor', $row->id_setor ?? 0) . "', '$row->setor')",
                    title: 'Excluir setor',
                    disabled: is_null($row->id_setor)
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function editDepartamento(int $id): ResponseInterface
    {
        return $this->baseEdit(new EmpresaDepartamentoModel, $id, 'Departamento não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function createDepartamento(): ResponseInterface
    {
        return $this->baseCreate(new EmpresaDepartamentoModel, new EmpresaDepartamentoEntity, 'Departamento criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function updateDepartamento(int $id): ResponseInterface
    {
        return $this->baseUpdate(new EmpresaDepartamentoModel, $id, 'Departamento atualizado com sucesso!', 'Departamento não encontrado.');
    }

    public function deleteDepartamento(int $id): ResponseInterface
    {
        return $this->baseDelete(new EmpresaDepartamentoModel, $id, 'Departamento excluído com sucesso!');
    }

    public function newArea(int $idDepartamento): ResponseInterface
    {
        if ($data = (new EmpresaDepartamentoModel)
            ->select('id as id_departamento, nome AS nome_departamento')
            ->find($idDepartamento)) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Departamento não encontrado.');
    }

    public function editArea(int $id): ResponseInterface
    {
        $data = db_connect()
            ->table('empresa_areas a')
            ->select('a.*, b.nome AS nome_departamento', false)
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('a.id', $id)
            ->get()
            ->getRow();
        if ($data) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Área não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function createArea(): ResponseInterface
    {
        return $this->baseCreate(new EmpresaAreaModel, new EmpresaAreaEntity, 'Área criada com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function updateArea(int $id): ResponseInterface
    {
        return $this->baseUpdate(new EmpresaAreaModel, $id, 'Área atualizada com sucesso!', 'Área não encontrada.');
    }

    public function deleteArea(int $id): ResponseInterface
    {
        return $this->baseDelete(new EmpresaAreaModel, $id, 'Área excluída com sucesso!');
    }

    public function newSetor(int $idArea): ResponseInterface
    {
        $data = db_connect()
            ->table('empresa_areas a')
            ->select('a.id AS id_area', false)
            ->select('a.nome AS nome_area', false)
            ->select('b.nome AS nome_departamento', false)
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('a.id', $idArea)
            ->get()
            ->getRow();
        if ($data) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Área não encontrada.');
    }

    public function editSetor(int $id): ResponseInterface
    {
        $data = db_connect()
            ->table('empresa_setores a')
            ->select('a.*, b.nome AS nome_area', false)
            ->select('c.nome AS nome_departamento', false)
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('a.id', $id)
            ->get()
            ->getRow();
        if ($data) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Setor não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function createSetor(): ResponseInterface
    {
        return $this->baseCreate(new EmpresaSetorModel, new EmpresaSetorEntity, 'Setor criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function updateSetor(int $id): ResponseInterface
    {
        return $this->baseUpdate(new EmpresaSetorModel, $id, 'Setor atualizado com sucesso!', 'Setor não encontrado.');
    }

    public function deleteSetor(int $id): ResponseInterface
    {
        return $this->baseDelete(new EmpresaSetorModel, $id, 'Setor excluído com sucesso!');
    }
}
