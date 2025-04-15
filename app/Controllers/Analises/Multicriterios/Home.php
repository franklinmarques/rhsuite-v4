<?php

namespace App\Controllers\Analises\Multicriterios;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseMulticriterioEntity;
use App\Libraries\DataTables;
use App\Models\AnaliseMulticriterioModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/multicriterios/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseMulticriterioModel)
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
                ButtonCell::edit(
                    onclick: "editAnaliseMulticriterio('" . url_to('analises_multicriterios.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise multicritério'
                ) .
                ButtonCell::delete(
                    onclick: "deleteAnaliseMulticriterio('" . url_to('analises_multicriterios.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise multicritério'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_multicriterios.edit', $row->id),
                    title: 'Dimensões',
                    text: 'Dimensões'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_multicriterios.edit', $row->id),
                    title: 'Critérios',
                    text: 'Critérios'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_multicriterios.edit', $row->id),
                    title: 'Concorrentes',
                    text: 'Concorrentes'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_multicriterios.edit', $row->id),
                    title: 'Peso/desempenho',
                    text: 'Peso/desempenho'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_multicriterios.edit', $row->id),
                    title: 'Consolidação',
                    text: 'Consolidação'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseMulticriterioModel, $id, 'Análise multicritério não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseMulticriterioModel, new AnaliseMulticriterioEntity, 'Análise multicritério criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseMulticriterioModel, $id, 'Análise multicritério atualizada com sucesso.', 'Análise multicritério não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseMulticriterioModel, $id, 'Análise multicritério excluída com sucesso.');
    }
}