<?php

namespace App\Controllers\Plataforma;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Controllers\FiltersTrait;
use App\Enums\Usuario\TipoVinculoEnum;
use App\Libraries\DataTables;
use App\Models\Abcbr304PaginaVisitadaModel;
use CodeIgniter\HTTP\ResponseInterface;

class PaginasVisitadas extends BaseController
{
    use FiltersTrait;

    public function index(): string
    {
        $data = $this->getQueryParams();
        $totalFilters = count($data);
        $this->addRequiredParams($data, ['inicio', 'termino']);
        $data['totalFilters'] = $totalFilters;
        return view('plataforma/paginas_visitadas', $data);
    }

    public function list(): ResponseInterface
    {
        parse_str($this->request->getPost('filtro'), $filtro);

        $qb = db_connect()->table('abcbr304_paginas_visitadas a')
            ->select('a.id, a.id_usuario, a.nome_usuario, a.tipo_usuario')
            ->select('a.url_pagina, a.data_hora_acesso, c.nome AS departamento')
            ->select(TipoVinculoEnum::dbCase('b.tipo_vinculo'))
            ->select(["DATE_FORMAT(a.data_hora_acesso, '%d/%m/%Y %H:%i:%s') AS data_hora_acesso_de"], false)
            ->join('usuarios b', 'b.id = a.id_usuario', 'left')
            ->join('empresa_departamentos c', 'c.id = b.id_depto', 'left');

        $usuarios = db_connect()->newQuery()
            ->select('TRIM(s.nome_usuario) AS nome_usuario')
            ->fromSubquery($qb, 's')
            ->orderBy('TRIM(s.nome_usuario)')
            ->groupBy('s.nome_usuario')
            ->get()->getResultArray();
        $departamentos = db_connect()->newQuery()
            ->select('TRIM(s.departamento) AS departamento')
            ->fromSubquery($qb, 's')
            ->orderBy('TRIM(s.departamento)')
            ->groupBy('s.departamento')
            ->get()->getResultArray();

        $sql = $qb
            ->when($filtro['usuario'] ?? null, static function ($query, $usuario) {
                $query->where('a.nome_usuario', $usuario);
            })
            ->when($filtro['departamento'] ?? null, static function ($query, $departamento) {
                $query->where('c.nome', $departamento);
            })
            ->when($filtro['inicio'] ?? null, static function ($query, $dataInicio) {
                $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
                $query->where('a.data_hora_acesso >=', $dataInicio);
            })
            ->when($filtro['termino'] ?? null, static function ($query, $dataTermino) {
                $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
                $query->where('a.data_hora_acesso <=', $dataTermino);
            })
            ->getCompiledSelect();

        $output = (new DataTables)->query($sql);
        $data = [];
        $desabilitarDelecao = !in_array(session('tipo'), ['administrador', 'empresa']);

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->id_usuario,
                $row->nome_usuario,
                $row->tipo_vinculo ?? str_replace('_', ' ', ucfirst($row->tipo_usuario)),
                $row->url_pagina,
                $row->data_hora_acesso_de,
                ButtonCell::delete(
                    onclick: "deletePaginaVisitada('" . url_to('paginas_visitadas.delete', $row->id) . "', $row->id)",
                    title: 'Excluir acesso',
                    disabled: $desabilitarDelecao
                )
            ];
        }
        $output->data = $data;
        $usuarios = array_column($usuarios, 'nome_usuario', 'nome_usuario');
        $departamentos = array_column($departamentos, 'departamento', 'departamento');
        $output->dropdown = [
            'usuario' => form_dropdown('', ['' => 'Todos'] + $usuarios, $filtro['usuario'] ?? ''),
            'departamento' => form_dropdown('', ['' => 'Todos'] + $departamentos, $filtro['departamento'] ?? ''),
        ];
        return $this->response->setJSON($output);
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new Abcbr304PaginaVisitadaModel, $id, 'Log de página acessada excluído com sucesso.');
    }

    public function deleteAll(): ResponseInterface
    {
        $idUsuario = $this->request->getPost('id_usuario');
        $dataInicio = $this->request->getPost('data_inicio');
        $dataTermino = $this->request->getPost('data_termino');
        $query = db_connect()
            ->table('abcbr304_paginas_visitadas')
            ->when($idUsuario, static function ($query, $idUsuario) {
                $query->where('id_usuario', $idUsuario);
            })
            ->when($dataInicio, static function ($query, $dataInicio) {
                $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
                $query->where('data_hora_acesso >=', $dataInicio);
            })
            ->when($dataTermino, static function ($query, $dataTermino) {
                $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
                $query->where('data_hora_acesso <=', $dataTermino);
            })
            ->when(session('tipo') == 'funcionario', static function ($query) {
                $query->where('id_empresa', session('empresa'));
            });
        if (!$query->delete()) {
            return $this->response->setStatusCode(400);
        }
        if ($query->db()->affectedRows()) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Logs de páginas acessadas excluídos com sucesso.']);
        }
        return $this->response->setStatusCode(204);
    }
}
