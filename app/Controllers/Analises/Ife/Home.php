<?php

namespace App\Controllers\Analises\Ife;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseIfeEntity;
use App\Libraries\DataTables;
use App\Models\AnaliseIfeModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/ife/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseIfeModel)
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
                    onclick: "editAnaliseIfe('" . url_to('analises_ife.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise IFE'
                ) .
                ActionCell::delete(
                    onclick: "deleteAnaliseIfe('" . url_to('analises_ife.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise IFE'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ife.ambientes', $row->id),
                    title: 'Pontos fracos/fortes',
                    text: 'Pontos fracos/fortes'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ife.edit', $row->id),
                    title: 'Peso/impacto',
                    text: 'Peso/impacto'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_ife.edit', $row->id),
                    title: 'Consolidação IFE',
                    text: 'Consolidação IFE'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseIfeModel, $id, 'Análise IFE não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseIfeModel, new AnaliseIfeEntity, 'Análise IFE criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseIfeModel, $id, 'Análise IFE atualizada com sucesso.', 'Análise IFE não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseIfeModel, $id, 'Análise IFE excluída com sucesso.');
    }
}