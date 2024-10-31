<?php

namespace App\Controllers;

use App\Cells\ActionCell;
use App\Entities\GestaoDeVagaEntity;
use App\Enums\GestaoDeVaga\StatusEnum;
use App\Enums\GestaoDeVaga\TipoVinculoEnum;
use App\Libraries\DataTables;
use App\Models\EscolaridadeModel;
use App\Models\EstadoModel;
use App\Models\GestaoDeVagaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class GestaoDeVagas extends BaseController
{
    public function index(): string
    {
        $estados = (new EstadoModel)->orderBy('estado')->asArray()->findAll();
        $escolaridades = (new EscolaridadeModel)->orderBy('nome')->asArray()->findAll();
        return view('gestao_de_vagas', [
            'status' => StatusEnum::dropdown(),
            'estados' => ['' => 'selecione...'] + array_column($estados, 'estado', 'uf'),
            'escolaridades' => ['' => 'selecione...'] + array_column($escolaridades, 'nome', 'id'),
            'tiposDeVinculo' => TipoVinculoEnum::dropdown(),
        ]);
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('gestao_vagas a')
            ->select('a.codigo, a.id_requisicao_pessoal')
            ->select(StatusEnum::dbCase('status'))
            ->select(["a.data_abertura, IFNULL(CONCAT(b.nome, '/', c.nome), a.cargo_funcao_alternativo) AS cargo_funcao"], false)
            ->select('a.quantidade, a.cidade_vaga, a.bairro_vaga, b.nome AS cargo, c.nome AS funcao')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->codigo,
                $row->id_requisicao_pessoal,
                $row->status,
                $row->data_abertura_de,
                $row->cargo_funcao,
                $row->quantidade,
                $row->cidade_vaga,
                $row->bairro_vaga,
                ActionCell::edit(
                    onclick: "editVaga('" . url_to('gestao_de_vagas.edit', $row->codigo) . "')",
                    title: 'Editar vaga'
                ) .
                ActionCell::delete(
                    onclick: "deleteVaga('" . url_to('gestao_de_vagas.delete', $row->codigo) . "', '$row->codigo')",
                    title: 'Excluir vaga'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function new(): ResponseInterface
    {
        $data = db_connect()
            ->table('gestao_vagas')
            ->select(['IFNULL(MAX(codigo) + 1, 1) AS codigo'], false)
            ->get()
            ->getRow();
        $data->requisicoes_pessoal = form_dropdown('', $this->gerRequisicoesDePessoal(), '');
        $data->cargos = form_dropdown('', $this->getCargos(), '');
        $data->funcoes = form_dropdown('', ['' => 'selecione...']);
        $data->cidades = form_dropdown('', ['' => 'selecione...']);
        return $this->response->setJSON($data);
    }

    public function edit(int $codigo): ResponseInterface
    {
        if (!$data = (new GestaoDeVagaModel)->find($codigo)) {
            throw new PageNotFoundException('Vaga não encontrada.');
        }
        $data->requisicoes_pessoal = form_dropdown('', $this->gerRequisicoesDePessoal(), $data->id_requisicao_pessoal);
        $data->cargos = form_dropdown('', $this->getCargos(), $data->id_cargo);
        $data->funcoes = form_dropdown('', $this->getFuncoes($data->id_cargo), $data->id_funcao);
        $data->cidades = form_dropdown('', $this->getCidades(), $data->cidade_vaga);
        return $this->response->setJSON($data);
    }

    public function searchFuncoes(): ResponseInterface
    {
        $funcoes = $this->getFuncoes($this->request->getGet('id_cargo'));
        return $this->response->setJSON(['funcoes' => form_dropdown('', $funcoes)]);
    }

    public function searchCidades(): ResponseInterface
    {
        $cidades = $this->getCidades($this->request->getGet('uf'));
        return $this->response->setJSON(['cidades' => form_dropdown('', $cidades)]);
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new GestaoDeVagaModel, new GestaoDeVagaEntity, 'Vaga criada com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update(int $codigo): ResponseInterface
    {
        return $this->baseUpdate(new GestaoDeVagaModel, $codigo, 'Vaga atualizada com sucesso!', 'Vaga não encontrada.');
    }

    public function delete(int $codigo): ResponseInterface
    {
        return $this->baseDelete(new GestaoDeVagaModel, $codigo, 'Vaga excluída com sucesso!');
    }

    private function gerRequisicoesDePessoal(): array
    {
        $requisicoesDePessoal = db_connect()
            ->table('requisicoes_pessoal')
            ->where('id_empresa', session('id_empresa'))
            ->orderBy('id')
            ->get()
            ->getResult();
        return ['' => 'selecione...'] + array_column($requisicoesDePessoal, 'id', 'id');
    }

    private function getCargos(): array
    {
        $cargos = db_connect()
            ->table('empresa_cargos')
            ->where('id_empresa', session('id_empresa'))
            ->orderBy('nome')
            ->get()
            ->getResult();
        return ['' => 'selecione...'] + array_column($cargos, 'nome', 'id');
    }

    private function getFuncoes(?int $idCargo = null): array
    {
        $funcoes = db_connect()
            ->table('empresa_funcoes a')
            ->select('a.*', false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id', $idCargo)
            ->where('b.id_empresa', session('id_empresa'))
            ->orderBy('a.nome')
            ->get()
            ->getResult();
        return ['' => 'selecione...'] + array_column($funcoes, 'nome', 'id');
    }

    public function getCidades(string $uf = null): array
    {
        $cidades = db_connect()
            ->table('municipios a')
            ->join('estados b', 'b.cod_uf = a.cod_uf')
            ->where('b.uf', $uf)
            ->orderBy('a.municipio')
            ->get()
            ->getResult();
        return ['' => 'selecione...'] + array_column($cidades, 'municipio', 'municipio');
    }
}