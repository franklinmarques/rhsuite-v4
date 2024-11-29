<?php

namespace App\Controllers\Plataforma;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Controllers\FiltersTrait;
use App\Libraries\DataTables;
use App\Models\AcessoSistemaModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\ResponseInterface;

class LogsDeAcessos extends BaseController
{
    use FiltersTrait;

    public function index(): string
    {
        $data = $this->getQueryParams();
        $totalFilters = count($data);
        return view('plataforma/logs_de_acessos', ['totalFilters' => $totalFilters]);
    }

    protected function getAllQueryBuilderData(): BaseBuilder
    {
        return db_connect()
            ->table('acesso_sistema a')
            ->select('a.id, b.nome, a.data_acesso, a.data_saida')
            ->select(["DATE_FORMAT(a.data_acesso, '%d/%m/%Y &nbsp; %H:%i:%s') AS data_hora_acesso"])
            ->select(["DATE_FORMAT(a.data_saida, '%d/%m/%Y &nbsp; %H:%i:%s') AS data_hora_saida"])
            ->select('c.nome AS departamento, d.nome AS area, e.nome AS setor')
            ->select('f.nome AS cargo, g.nome AS funcao')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('empresa_departamentos c', 'c.id = b.id_depto', 'left')
            ->join('empresa_areas d', 'd.id = b.id_area', 'left')
            ->join('empresa_setores e', 'e.id = b.id_setor', 'left')
            ->join('empresa_cargos f', 'f.id = b.id_cargo', 'left')
            ->join('empresa_funcoes g', 'g.id = b.id_funcao', 'left')
            ->groupStart()
            ->where('a.id_usuario', session('id'))
            ->orWhere('b.id_empresa', session('id_empresa'))
            ->groupEnd();
    }

    protected function setFilters(BaseBuilder $qb): array
    {
        parse_str($this->request->getPost('filtro'), $filtro);
        $departamentos = db_connect()->newQuery()
            ->select('s.departamento')
            ->fromSubquery($qb, 's')
            ->groupBy('s.departamento')
            ->orderBy('s.departamento', 'ASC')
            ->get()->getResultArray();
        $areas = db_connect()->newQuery()
            ->select('s.area')
            ->fromSubquery($qb, 's')
            ->where('s.departamento', $filtro['departamento'] ?? false)
            ->groupBy('s.area')
            ->orderBy('s.area', 'ASC')
            ->get()->getResultArray();
        $setores = db_connect()->newQuery()
            ->select('s.setor')
            ->fromSubquery($qb, 's')
            ->where('s.departamento', $filtro['departamento'] ?? null)
            ->where('s.area', $filtro['area'] ?? null)
            ->groupBy('s.setor')
            ->orderBy('s.setor', 'ASC')
            ->get()->getResultArray();
        $cargos = db_connect()->newQuery()
            ->select('s.cargo')
            ->fromSubquery($qb, 's')
            ->groupBy('s.cargo')
            ->orderBy('s.cargo', 'ASC')
            ->get()->getResultArray();
        $funcoes = db_connect()->newQuery()
            ->select('s.funcao')
            ->fromSubquery($qb, 's')
            ->where('s.cargo', $filtro['cargo'] ?? null)
            ->groupBy('s.funcao')
            ->orderBy('s.funcao', 'ASC')
            ->get()->getResultArray();
        $departamentos = array_column($departamentos, 'departamento', 'departamento');
        $areas = array_column($areas, 'area', 'area');
        $setores = array_column($setores, 'setor', 'setor');
        $cargos = array_column($cargos, 'cargo', 'cargo');
        $funcoes = array_column($funcoes, 'funcao', 'funcao');
        return [
            'departamento' => form_dropdown('', ['' => 'Todos'] + $departamentos, $filtro['departamento'] ?? ''),
            'area' => form_dropdown('', ['' => 'Todas'] + $areas, $filtro['area'] ?? ''),
            'setor' => form_dropdown('', ['' => 'Todos'] + $setores, $filtro['setor'] ?? ''),
            'cargo' => form_dropdown('', ['' => 'Todos'] + $cargos, $filtro['cargo'] ?? ''),
            'funcao' => form_dropdown('', ['' => 'Todas'] + $funcoes, $filtro['funcao'] ?? ''),
        ];
    }

    public function list(): ResponseInterface
    {
        parse_str($this->request->getPost('filtro'), $filtro);
        $qb = $this->getAllQueryBuilderData();
        $dropdown = $this->setFilters($qb);
        $sql = $qb
            ->when($filtro['departamento'] ?? null, static function ($query, $departamento) {
                $query->where('c.nome', $departamento);
            })
            ->when($filtro['area'] ?? null, static function ($query, $area) {
                $query->where('d.nome', $area);
            })
            ->when($filtro['setor'] ?? null, static function ($query, $setor) {
                $query->where('e.nome', $setor);
            })
            ->when($filtro['cargo'] ?? null, static function ($query, $cargo) {
                $query->where('f.nome', $cargo);
            })
            ->when($filtro['funcao'] ?? null, static function ($query, $funcao) {
                $query->where('g.nome', $funcao);
            })
            ->orderBy('a.data_acesso', 'DESC')
            ->orderBy('a.data_saida', 'DESC')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->nome,
                $row->data_hora_acesso,
                $row->data_hora_saida,
                ActionCell::call(
                    onclick: "detalhesDoLogDeAcesso('" . url_to('logs_de_acessos.show', $row->id) . "')",
                    title: 'Ver detalhes do log de acesso',
                    text: '<i class="fa fa-exclamation-circle"></i>'
                ) .
                ActionCell::delete(
                    onclick: "deleteLogDeAcesso('" . url_to('logs_de_acessos.delete', $row->id) . "', '$row->id')",
                    title: 'Excluir log de acesso'
                ),
            ];
        }
        $output->data = $data;
        $output->dropdown = $dropdown;
        return $this->response->setJSON($output);
    }

    public function show(int $id): ResponseInterface
    {
        return $this->baseEdit(new AcessoSistemaModel, $id, 'Log de acesso não encontrado.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AcessoSistemaModel, $id, 'Log de acesso excluído com sucesso.');
    }

    public function deleteAll()
    {
        if ($dataInicio = $this->request->getPost('data_inicio')) {
            $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
        }
        if ($dataTermino = $this->request->getPost('data_termino')) {
            $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
        }
        $query = db_connect()
            ->table('acesso_sistema')
            ->whereIn('id_usuario', static function ($builder) {
                $builder->select('id')
                    ->from('usuarios')
                    ->where('id', session('id_empresa'))
                    ->orWhere('id_empresa', session('id_empresa'));
            })
            ->when($dataInicio, static function ($query, $dataInicio) {
                $query->groupStart()
                    ->where('data_acesso >=', $dataInicio)
                    ->orGroupStart()
                    ->where('data_saida >=', $dataInicio)
                    ->orWhere('data_saida', null)
                    ->groupEnd()
                    ->groupEnd();
            })
            ->when($dataTermino, static function ($query, $dataTermino) {
                $query->groupStart()
                    ->where('data_acesso <=', $dataTermino)
                    ->orGroupStart()
                    ->where('data_saida <=', $dataTermino)
                    ->orWhere('data_saida', null)
                    ->groupEnd()
                    ->groupEnd();
            });
        if (!$query->delete()) {
            return $this->response->setStatusCode(400);
        }
        if ($query->db()->affectedRows()) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Logs de acessos excluídos com sucesso.']);
        }
        return $this->response->setStatusCode(204);
    }
}
