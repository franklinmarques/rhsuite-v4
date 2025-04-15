<?php

namespace App\Controllers\Analises\Percepcao;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\AnalisePercepcaoEntity;
use App\Enums\AnalisePercepcao\TipoEnum;
use App\Libraries\DataTables;
use App\Models\AnalisePercepcaoModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/percepcao/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnalisePercepcaoModel)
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
                    onclick: "editAnalisePercepcao('" . url_to('analises_percepcao.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise percepção'
                ) .
                ButtonCell::delete(
                    onclick: "deleteAnalisePercepcao('" . url_to('analises_percepcao.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise percepção'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_percepcao.edit', $row->id),
                    title: 'Atributos',
                    text: 'Atributos'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_percepcao.edit', $row->id),
                    title: 'Concorrentes',
                    text: 'Concorrentes'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_percepcao.edit', $row->id),
                    title: 'Grupos',
                    text: 'Grupos'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_percepcao.edit', $row->id),
                    title: 'Pontuação',
                    text: 'Pontuação'
                ) .
                ButtonCell::goTo(
                    href: url_to('analises_percepcao.edit', $row->id),
                    title: 'Mapa consolidado',
                    text: 'Mapa consolidado'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnalisePercepcaoModel, $id, 'Análise percepção não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnalisePercepcaoModel, new AnalisePercepcaoEntity, 'Análise percepção criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnalisePercepcaoModel, $id, 'Análise percepção atualizada com sucesso.', 'Análise percepção não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnalisePercepcaoModel, $id, 'Análise percepção excluída com sucesso.');
    }
}