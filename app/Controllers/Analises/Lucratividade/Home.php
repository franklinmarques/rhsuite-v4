<?php

namespace App\Controllers\Analises\Lucratividade;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseLucratividadeEntity;
use App\Libraries\DataTables;
use App\Models\AnaliseLucratividadeModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/lucratividade/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseLucratividadeModel)
            ->builder()
            ->select('nome, data, id, descricao')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data_de"], false)
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables(['search' => ['nome', 'descricao']]))->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_de,
                ActionCell::edit(
                    onclick: "editAnaliseLucratividade('" . url_to('analises_lucratividade.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise IFE'
                ) .
                ActionCell::delete(
                    onclick: "deleteAnaliseLucratividade('" . url_to('analises_lucratividade.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise IFE'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_lucratividade.edit', $row->id),
                    title: 'Mercados/clientes',
                    text: 'Mercados/clientes'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_lucratividade.edit', $row->id),
                    title: 'Mapa mercados/clientes',
                    text: 'Mapa mercados/clientes'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseLucratividadeModel, $id, 'Análise de lucratividade não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseLucratividadeModel, new AnaliseLucratividadeEntity, 'Análise de lucratividade criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseLucratividadeModel, $id, 'Análise de lucratividade atualizada com sucesso.', 'Análise de lucratividade não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseLucratividadeModel, $id, 'Análise de lucratividade excluída com sucesso.');
    }
}