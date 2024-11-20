<?php

namespace App\Controllers\Analises\Efe;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\AnaliseEfeEntity;
use App\Libraries\DataTables;
use App\Models\AnaliseEfeModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('analises/efe/home');
    }

    public function list(): ResponseInterface
    {
        $sql = (new AnaliseEfeModel)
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
                    onclick: "editAnaliseEfe('" . url_to('analises_efe.edit', $row->id ?? 0) . "')",
                    title: 'Editar análise EFE'
                ) .
                ActionCell::delete(
                    onclick: "deleteAnaliseEfe('" . url_to('analises_efe.delete', $row->id ?? 0) . "', '$row->nome')",
                    title: 'Excluir análise EFE'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_efe.edit', $row->id),
                    title: 'Riscos/oportunidades',
                    text: 'Riscos/oportunidades'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_efe.edit', $row->id),
                    title: 'Peso/impacto',
                    text: 'Peso/impacto'
                ) .
                ActionCell::goTo(
                    href: url_to('analises_efe.edit', $row->id),
                    title: 'Consolidação EFE',
                    text: 'Consolidação EFE'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AnaliseEfeModel, $id, 'Análise EFE não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AnaliseEfeModel, new AnaliseEfeEntity, 'Análise EFE criada com sucesso.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AnaliseEfeModel, $id, 'Análise EFE atualizada com sucesso.', 'Análise EFE não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AnaliseEfeModel, $id, 'Análise EFE excluída com sucesso.');
    }
}