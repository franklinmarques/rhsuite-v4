<?php

namespace App\Controllers\Pesquisas;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\PesquisaModeloEntity;
use App\Enums\PesquisaTipoEnum;
use App\Libraries\DataTables;
use App\Models\PesquisaModeloModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Modelos extends BaseController
{
    public function index(): string
    {
        return view('pesquisas/modelos', ['tipos' => PesquisaTipoEnum::dropdown()]);
    }

    public function list(): ResponseInterface
    {
        $sql = (new PesquisaModeloModel)
            ->builder()
            ->select('nome, tipo, id, exclusao_bloqueada')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        $tipos = PesquisaTipoEnum::labels();
        $urls = [
            PesquisaTipoEnum::CLIMA->value => 'pesquisas.questoes',
            PesquisaTipoEnum::ENEAGRAMA->value => 'pesquisas.personalidade',
            PesquisaTipoEnum::JUNG->value => 'pesquisas.jung',
            PesquisaTipoEnum::PERFIL->value => 'pesquisas.alternativas',
            PesquisaTipoEnum::PERFIS->value => 'pesquisas.alternativas',
            PesquisaTipoEnum::ORIENTACOES->value => 'pesquisas.orientacoes',
        ];
        $urlsEstilo = [
            PesquisaTipoEnum::JUNG->value => 'pesquisas.jung.estilos',
            PesquisaTipoEnum::ORIENTACOES->value => 'pesquisas.lifo.estilos',
        ];
        foreach ($output->data as $row) {
            $urlEstilo = $urlsEstilo[$row->tipo] ?? '/';
            $data[] = [
                $row->nome,
                $tipos[$row->tipo] ?? null,
                ActionCell::edit(
                    onclick: "editModelo('" . url_to('pesquisas.modelos.edit', $row->id) . "')",
                    title: 'Editar modelo de pesquisa'
                ) .
                ActionCell::delete(
                    onclick: "deleteModelo('" . url_to('pesquisas.modelos.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir modelo de pesquisa',
                    disabled: $row->exclusao_bloqueada
                ) .
                ActionCell::goTo(
                    href: url_to('pesquisas.modelos.instrucoes', $row->id),
                    title: 'Editar instruções',
                    text: 'Instruções',
                    icon: 'pencil',
                    disabled: $row->exclusao_bloqueada
                ) .
                ActionCell::goTo(
                    href: url_to($urls[$row->tipo] ?? 'pesquisas.questoes', $row->id),
                    title: 'Gerenciar questões',
                    text: 'Questões',
                    icon: 'list',
                    disabled: $row->exclusao_bloqueada
                ) .
                ActionCell::goTo(
                    href: url_to($urlEstilo, $row->id),
                    title: 'Configurar estilos',
                    text: 'Estilos',
                    icon: 'list',
                    disabled: $urlEstilo == '/'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $entity = new PesquisaModeloEntity($this->request->getPost());
        $entity->exclusao_bloqueada = $this->request->getPost('exclusao_bloqueada');
        return $this->baseCreate(new PesquisaModeloModel, $entity, 'Modelo de pesquisa criado com sucesso!');
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new PesquisaModeloModel, $id, 'Modelo de pesquisa não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new PesquisaModeloModel, $id, 'Modelo de pesquisa atualizado com sucesso!', 'Modelo de pesquisa não encontrado.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new PesquisaModeloModel, $id, 'Modelo de pesquisa excluído com sucesso!');
    }

    public function instrucoes(int $id): string
    {
        if ($modelo = (new PesquisaModeloModel)->find($id)) {
            return view('pesquisas/instrucoes', ['modelo' => $modelo]);
        }
        throw new PageNotFoundException('Modelo de pesquisa não encontrado.');
    }
}
