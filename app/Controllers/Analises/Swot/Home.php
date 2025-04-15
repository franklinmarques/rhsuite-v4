<?php

namespace App\Controllers\Analises\Swot;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseSwotEntity;
use App\Libraries\DataTables;
use App\Models\AnaliseSwotModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/swot/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseSwotModel)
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
                    onclick: "editAnaliseSwot('" . url_to('analises_swot.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise SWOT'
                ) .
                ButtonCell::delete(
                    onclick: "deleteAnaliseSwot('" . url_to('analises_swot.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise SWOT'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_swot.edit', $row->id),
                    title: 'Riscos/oportunidades',
                    text: 'Riscos/oportunidades'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_swot.edit', $row->id),
                    title: 'Pontos fortes/fracos',
                    text: 'Pontos fortes/fracos'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_swot.edit', $row->id),
                    title: 'Consolidação SWOT',
                    text: 'Consolidação SWOT'
                ) .
                ButtonCell::print(
                    href: url_to('analises_swot.edit', $row->id),
                    title: 'Imprimir análise SWOT',
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseSwotModel, $id, 'Análise SWOT não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseSwotModel, new AnaliseSwotEntity, 'Análise SWOT criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseSwotModel, $id, 'Análise SWOT atualizada com sucesso.', 'Análise SWOT não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseSwotModel, $id, 'Análise SWOT excluída com sucesso.');
    }
}