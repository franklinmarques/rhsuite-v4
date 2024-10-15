<?php

namespace App\Controllers\Pesquisas;

use App\Cells\ActionCell;
use App\Entities\PesquisaEntity;
use App\Enums\PesquisaTipoEnum;
use App\Libraries\DataTables;
use App\Models\PesquisaModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Clima extends Home
{
    protected string $tipo = PesquisaTipoEnum::CLIMA->value;

    public function index(): string
    {
        return view('pesquisas/clima');
    }

    public function list()
    {
        $sql = db_connect()
            ->table('pesquisa a')
            ->select('a.nome, a.data_inicio, a.data_termino, a.id')
            ->select("DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio_de", false)
            ->select("DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino_de", false)
            ->join('pesquisa_modelos b', 'b.id = a.id_modelo')
            ->join('pesquisa_avaliadores c', "ON c.id_pesquisa = a.id AND b.tipo = 'E'", 'left')
            ->join('usuarios d', 'd.id = c.id_avaliador', 'left')
            ->where('b.id_empresa', session('id_empresa'))
            ->where('b.tipo', PesquisaTipoEnum::CLIMA->value)
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_inicio_de,
                $row->data_termino_de,
                ActionCell::edit(
                    onclick: "editPesquisa('" . url_to('pesquisas.clima.edit', $row->id) . "')",
                    title: 'Editar modelo de pesquisa'
                ) .
                ActionCell::delete(
                    onclick: "deletePesquisa('" . url_to('pesquisas.clima.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir modelo de pesquisa',
                ) .
                ActionCell::edit(
                    onclick: "editParticipantes('" . url_to('pesquisas.modelos.edit', $row->id) . "')",
                    title: 'Editar participantes',
                    text: 'Participantes'
                ) .
                ActionCell::goTo(
                    href: url_to('pesquisas.modelos.instrucoes', $row->id),
                    title: 'Editar instruções',
                    text: 'Relatórios',
                    icon: 'pencil'
                ) .
                ActionCell::goTo(
                    href: url_to('pesquisas.questoes', $row->id),
                    title: 'Gerenciar questões',
                    text: 'Status',
                    icon: 'list'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id)
    {
        return $this->baseEdit(new PesquisaModel, $id, 'Pesquisa não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function create()
    {
        return $this->baseCreate(new PesquisaModel, new PesquisaEntity, 'Pesquisa criada com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update(int $id)
    {
        return $this->baseUpdate(new PesquisaModel, $id, 'Pesquisa atualizada com sucesso!', 'Pesquisa não encontrada.');
    }

    public function delete(int $id)
    {
        return $this->baseDelete(new PesquisaModel, $id, 'Pesquisa excluída com sucesso!');
    }
}
