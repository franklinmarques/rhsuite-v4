<?php

namespace App\Controllers\Analises\Adl;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseAdlEntity;
use App\Enums\AnaliseAdl\TipoEnum;
use App\Libraries\DataTables;
use App\Models\AnaliseAdlModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/adl/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseAdlModel)
            ->builder()
            ->select('nome, data')
            ->select(TipoEnum::dbCase('tipo'))
            ->select('id, descricao')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data_de"], false)
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables(['search' => ['nome', 'descricao']]))->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_de,
                $row->tipo,
                ButtonCell::edit(
                    onclick: "editAnaliseAdl('" . url_to('analises_adl.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise ADL'
                ) .
                ButtonCell::delete(
                    onclick: "deleteAnaliseAdl('" . url_to('analises_adl.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise ADL'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_adl.edit', $row->id),
                    title: 'Produtos/unidades negócios',
                    text: 'Produtos/unidades negócios'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_adl.edit', $row->id),
                    title: 'Maturidade indústria/segmento',
                    text: 'Maturidade indústria/segmento'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_adl.edit', $row->id),
                    title: 'Matriz ADL',
                    text: 'Matriz ADL'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseAdlModel, $id, 'Análise ADL não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseAdlModel, new AnaliseAdlEntity, 'Análise ADL criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseAdlModel, $id, 'Análise ADL atualizada com sucesso.', 'Análise ADL não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseAdlModel, $id, 'Análise ADL excluída com sucesso.');
    }
}