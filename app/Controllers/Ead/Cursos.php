<?php

namespace App\Controllers\Ead;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\EadCursoEntity;
use App\Enums\EadCurso\PublicoEnum;
use App\Enums\Usuario\TipoEnum;
use App\Libraries\DataTables;
use App\Models\EadCursoModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\ResponseInterface;

class Cursos extends BaseController
{
    public function index(): string
    {
        $params = $this->getQueryParams(['acesso', 'categoria', 'area_conhecimento']);
        return view('ead/cursos', ['totalFilters' => count($params)]);
    }

    protected function getAllQueryBuilderData(): BaseBuilder
    {
        $idUsuario = session('id');
        return db_connect()->table('ead_cursos AS a')
            ->select('a.id')
            ->select(PublicoEnum::dbCase('a.publico', 'acesso'))
            ->select("CASE WHEN a.id_empresa = '$idUsuario' THEN 'Desenvolvido' 
                            WHEN b.tipo = 'Administrador' AND a.publico = 1 THEN 'Gratuito'
                            WHEN COUNT(d.id) > 0 THEN 'Comprado' 
                            ELSE 'À venda' END AS tipo", false)
            ->select('a.nome, a.id_empresa, a.status')
            ->select('COUNT(c.id) AS qtde_paginas', false)
            ->select('COUNT(d.id) AS tipo_curso', false)
            ->select('a.categoria, area_conhecimento')
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->join('ead_cursos_paginas c', 'c.id_curso = a.id', 'left')
            ->join('ead_usuarios d', "d.id_curso = a.id AND d.id_usuario = '$idUsuario'", 'left')
            ->groupBy('a.id');
    }

    protected function setFilters($qb): array
    {
        $acessos = db_connect()->newQuery()
            ->select('s.acesso')
            ->fromSubquery($qb, 's')
            ->groupBy('s.acesso')
            ->orderBy('s.acesso')
            ->get()->getResultArray();
        $acessos = array_column($acessos, 'acesso', 'acesso');

        $tipos = db_connect()->newQuery()
            ->select('s.tipo')
            ->fromSubquery($qb, 's')
            ->groupBy('s.tipo')
            ->orderBy('s.tipo')
            ->get()->getResultArray();
        $tipos = array_column($tipos, 'tipo', 'tipo');

        $categorias = db_connect()->newQuery()
            ->select('s.categoria')
            ->fromSubquery($qb, 's')
            ->groupBy('s.categoria')
            ->orderBy('s.categoria')
            ->get()->getResultArray();
        $categorias = array_column($categorias, 'categoria', 'categoria');

        $areasConhecimento = db_connect()->newQuery()
            ->select('s.area_conhecimento')
            ->fromSubquery($qb, 's')
            ->groupBy('s.area_conhecimento')
            ->orderBy('s.area_conhecimento')
            ->get()->getResultArray();
        $areasConhecimento = array_column($areasConhecimento, 'area_conhecimento', 'area_conhecimento');

        mb_parse_str($this->request->getGet('filtro'), $get);

        return [
            'acesso' => form_dropdown('', ['' => 'Todos'] + $acessos, $filtro['acesso'] ?? ''),
            'tipo' => form_dropdown('', ['' => 'Todos'] + $tipos, $filtro['tipo'] ?? ''),
            'categoria' => form_dropdown('', ['' => 'Todas'] + $categorias, $filtro['categoria'] ?? ''),
            'area_conhecimento' => form_dropdown('', ['' => 'Todas'] + $areasConhecimento, $filtro['area_conhecimento'] ?? ''),
        ];
    }

    public function list(): ResponseInterface
    {
        $qb = $this->getAllQueryBuilderData();
        $dropdowns = $this->setFilters($qb);
        $idUsuario = session('id');
        mb_parse_str($this->request->getGet('filtro'), $filtro);
        $sql = $qb
            ->when(($acesso = $filtro['acesso'] ?? null) and session('tipo') == TipoEnum::ADMINISTRADOR->value, static function ($qb) use ($acesso) {
                if ($acesso == 'Publico') {
                    $qb->where('a.publico', PublicoEnum::PUBLICO->value);
                } elseif ($acesso == 'Oculto') {
                    $qb->where('a.publico', PublicoEnum::OCULTO->value);
                }
            })
            ->when(($tipo = $filtro['tipo'] ?? null) and session('tipo') == TipoEnum::EMPRESA->value, static function ($qb) use ($idUsuario, $tipo) {
                switch ($tipo) {
                    case '1':
                        $qb->where('a.id_empresa', $idUsuario);
                        break;
                    case '2':
                        $qb->where('a.id_empresa !=', $idUsuario)
                            ->where('b.tipo', TipoEnum::ADMINISTRADOR->value)
                            ->where('a.publico', 1);
                        break;
                    case '3':
                        $qb->notGroupStart()
                            ->groupStart()
                            ->where('a.id_empresa', $idUsuario)
                            ->orWhere('b.tipo', TipoEnum::ADMINISTRADOR->value)
                            ->groupEnd()
                            ->where('a.publico', 1)
                            ->groupEnd()
                            ->whereNot('d.id IS NOT NULL');
                        break;
                    case '4':
                        $qb->notGroupStart()
                            ->groupStart()
                            ->where('a.id_empresa', $idUsuario)
                            ->orWhere('b.tipo', TipoEnum::ADMINISTRADOR->value)
                            ->groupEnd()
                            ->where('a.publico', 1)
                            ->groupEnd()
                            ->whereNot('d.id IS NULL');
                }
            })
            ->when($filtro['categoria'] ?? null, static function ($qb, $categoria) {
                $qb->where('a.categoria', $categoria);
            })
            ->when($filtro['area_conhecimento'] ?? null, static function ($qb, $area_conhecimento) {
                $qb->where('a.area_conhecimento', $area_conhecimento);
            })
            ->getCompiledSelect();
//        var_dump($sql);
//        exit;
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->acesso,
                $row->tipo,
                $row->nome,
                ButtonCell::edit(
                    onclick: "editCurso('" . url_to('documentos_termos.edit', $row->id) . "')",
                    title: 'Editar treinamento'
                ) .
                ButtonCell::delete(
                    onclick: "deleteCurso('" . url_to('documentos_termos.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir treinamento'
                ) .
                ButtonCell::print(
                    href: url_to('documentos_termos.show', $row->id),
                    title: 'Visualizar documento',
                    text: 'teste'
                ),
            ];
        }
        $output->data = $data;
        $output->dropdowns = $dropdowns;
        return $this->response->setJSON($output);
    }

    public function edit($id): ResponseInterface
    {
        return $this->baseEdit(new EadCursoModel, $id, 'Treinamento não encontrado.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new EadCursoModel, new EadCursoEntity, 'Treinamento criado com sucesso!');
    }

    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new EadCursoModel, $id, 'Treinamento atualizado com sucesso!', 'Treinamento não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new EadCursoModel, $id, 'Treinamento excluído com sucesso!');
    }
}