<?php

namespace App\Controllers\Analises\Ge;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseGeEntity;
use App\Enums\AnaliseGe\StatusEnum;
use App\Libraries\DataTables;
use App\Models\AnaliseGeModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/ge/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseGeModel)
            ->builder()
            ->select('nome, data')
            ->select(StatusEnum::dbCase('tipo'))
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
                ActionCell::edit(
                    onclick: "editAnaliseGe('" . url_to('analises_ge.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise GE'
                ) .
                ActionCell::delete(
                    onclick: "deleteAnaliseGe('" . url_to('analises_ge.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise GE'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ge.edit', $row->id),
                    title: 'Produtos/unidades negócios',
                    text: 'Produtos/unidades negócios'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ge.edit', $row->id),
                    title: 'Índice de atratividade',
                    text: 'Índice de atratividade'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ge.edit', $row->id),
                    title: 'Força do negócio',
                    text: 'Força do negócio'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ge.edit', $row->id),
                    title: 'Análise GE',
                    text: 'Análise GE'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseGeModel, $id, 'Análise GE não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseGeModel, new AnaliseGeEntity, 'Análise GE criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseGeModel, $id, 'Análise GE atualizada com sucesso.', 'Análise GE não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseGeModel, $id, 'Análise GE excluída com sucesso.');
    }
}