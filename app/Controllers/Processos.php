<?php

namespace App\Controllers;

use App\Entities\Abcbr304ProcessoEntity;
use App\Enums\DocumentoTipoCategoriaEnum;
use App\Libraries\DataTables;
use App\Models\Abcbr304ProcessoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Processos extends BaseController
{
    public function index(): string
    {
        return view('processos', ['categorias' => DocumentoTipoCategoriaEnum::dropdown()]);
    }

    public function list(): ResponseInterface
    {
        $sql = (new Abcbr304ProcessoModel)
            ->builder()
            ->select('id, url_pagina, orientacoes_gerais')
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $categorias = DocumentoTipoCategoriaEnum::labels();
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->url_pagina,
                $row->orientacoes_gerais,
                '<button class="btn btn-sm btn-primary" onclick="editProcesso(\'' . url_to('processos.edit', (int)$row->id) . '\')" title="Editar processo"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProcesso(\'' . url_to('processos.delete', (int)$row->id) . '\',\'' . $row->id . '\')" title="Excluir processo"><i class="fa fa-trash"></i></button>',
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit($id): ResponseInterface
    {
        if ($data = (new Abcbr304ProcessoModel)->find($id)) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Processo não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new Abcbr304ProcessoModel, new Abcbr304ProcessoEntity);
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new Abcbr304ProcessoModel, $id, 'Processo não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new Abcbr304ProcessoModel, $id);
    }
}
